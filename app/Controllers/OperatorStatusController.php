<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\Request;
use App\Core\OperatorMonitor;
use App\Models\User;

/**
 * Controller para monitoramento de operadores (status online/offline) e ações.
 */
final class OperatorStatusController extends Controller
{
    /** Retorna lista de IDs de usuários que o usuário autenticado pode visualizar/gerir. */
    private function scopeUserIds(array $authUser): array
    {
        $role = (string)($authUser['role_key'] ?? '');
        if (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            $rows = DB::query('SELECT id FROM users WHERE is_active IN (0,1)')->fetchAll();
            return array_values(array_map(fn (array $r): int => (int)$r['id'], $rows));
        }

        if ($role === 'SECRETARIO') {
            $sid = (int)($authUser['secretaria_id'] ?? 0);
            if ($sid <= 0) {
                return [];
            }
            $rows = DB::query(
                'SELECT u.id
                 FROM users u
                 JOIN roles r ON r.id = u.role_id
                 WHERE u.secretaria_id = :sid
                   AND r.`key` IN ("DIRETOR", "TECNICO")',
                ['sid' => $sid]
            )->fetchAll();
            return array_values(array_map(fn (array $r): int => (int)$r['id'], $rows));
        }

        return [];
    }

    /** Verifica se o usuário autenticado pode gerenciar o usuário alvo */
    private function canManageUser(array $authUser, int $targetUserId): bool
    {
        if ($targetUserId <= 0) {
            return false;
        }

        $role = (string)($authUser['role_key'] ?? '');
        if (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            return true;
        }

        if ($role === 'SECRETARIO') {
            $allowed = $this->scopeUserIds($authUser);
            return in_array($targetUserId, $allowed, true);
        }

        return false;
    }

    /** Exibe a página de monitoramento com listas de usuários online/offline */
    public function index(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $ids = $this->scopeUserIds($user);
        if (empty($ids)) {
            $this->render('monitoramento/operadores', [
                'online' => [],
                'offline' => [],
                'counts' => ['online' => 0, 'offline24' => 0],
            ]);
            return;
        }

        $placeholders = [];
        $paramsIn = [];
        foreach ($ids as $i => $id) {
            $placeholders[] = ':u' . $i;
            $paramsIn['u' . $i] = $id;
        }

        $rows = DB::query(
            'SELECT u.id, u.name, u.email, u.is_active, u.secretaria_id,
                    r.`name` AS role_name, r.`key` AS role_key,
                    sec.name AS secretaria_name,
                    up.last_seen_at
             FROM users u
             JOIN roles r ON r.id = u.role_id
             LEFT JOIN secretarias sec ON sec.id = u.secretaria_id
             LEFT JOIN user_presence up ON up.user_id = u.id
             WHERE u.id IN (' . implode(',', $placeholders) . ')
             ORDER BY up.last_seen_at DESC',
            $paramsIn
        )->fetchAll();

        $now = time();
        $online = [];
        $offline = [];
        $offline24 = 0;

        foreach ($rows as $r) {
            $last = (string)($r['last_seen_at'] ?? '');
            $lastTs = $last !== '' ? strtotime(str_replace(' ', 'T', $last)) : false;
            $isOnline = ($lastTs !== false) && (($now - $lastTs) <= 120);

            $r['is_online'] = $isOnline;
            $r['last_seen_ts'] = ($lastTs !== false) ? $lastTs : null;

            if ($isOnline) {
                $online[] = $r;
            } else {
                $offline[] = $r;
                if ($lastTs !== false && ($now - $lastTs) <= 86400) {
                    $offline24++;
                }
            }
        }

        $this->render('monitoramento/operadores', [
            'online' => $online,
            'offline' => $offline,
            'counts' => ['online' => count($online), 'offline24' => $offline24],
        ]);
    }

    /** Endpoint AJAX para ações: histórico, bloquear/desbloquear usuários */
    public function actions(Request $request, array $params = []): void
    {
        $authUser = Auth::user();
        if ($authUser === null) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['sucesso' => false, 'mensagem' => 'Não autenticado.'], JSON_UNESCAPED_UNICODE);
            return;
        }

        $acao = (string)$request->input('acao', $request->query['acao'] ?? '');
        $targetUserId = (int)$request->input('usuario_id', $request->query['usuario_id'] ?? 0);

        if ($acao === 'historico') {
            if (!$this->canManageUser($authUser, $targetUserId)) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['sucesso' => false, 'mensagem' => 'Sem permissão.'], JSON_UNESCAPED_UNICODE);
                return;
            }

            $logs = DB::query(
                'SELECT created_at AS data_hora, action AS acao, path AS tabela_afetada, "" AS registro_id, ip_address
                 FROM user_audit_log
                 WHERE user_id = :uid
                 ORDER BY id DESC
                 LIMIT 200',
                ['uid' => $targetUserId]
            )->fetchAll();

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['sucesso' => true, 'dados' => $logs], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            return;
        }

        if ($acao === 'bloquear' || $acao === 'desbloquear') {
            if (!$this->canManageUser($authUser, $targetUserId)) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['sucesso' => false, 'mensagem' => 'Sem permissão.'], JSON_UNESCAPED_UNICODE);
                return;
            }

            $active = ($acao === 'desbloquear') ? 1 : 0;
            DB::query('UPDATE users SET is_active = :a WHERE id = :id', ['a' => $active, 'id' => $targetUserId]);

            if ($acao === 'bloquear') {
                DB::query('DELETE FROM user_presence WHERE user_id = :id', ['id' => $targetUserId]);
            }

            OperatorMonitor::log((int)$authUser['id'], strtoupper($acao), $request);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['sucesso' => true, 'mensagem' => $acao === 'bloquear' ? 'Usuário bloqueado.' : 'Usuário desbloqueado.'], JSON_UNESCAPED_UNICODE);
            return;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['sucesso' => false, 'mensagem' => 'Ação inválida.'], JSON_UNESCAPED_UNICODE);
    }
}
