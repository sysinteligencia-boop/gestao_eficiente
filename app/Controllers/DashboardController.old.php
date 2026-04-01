<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\Request;

final class DashboardController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $role = (string)$user['role_key'];
        $isExec = in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true);

        // Condições WHERE de acordo com o perfil
        $whereConditions = [];
        $params = [];

        if ($isExec) {
            // Acesso total: sem filtros
        } elseif ($role === 'SECRETARIO') {
            $userSid = (int)($user['secretaria_id'] ?? 0);
            $whereConditions[] = '(d.secretaria_id = :sid OR d.opened_by_user_id = :uid)';
            $params['sid'] = $userSid;
            $params['uid'] = (int)$user['id'];
        } elseif (in_array($role, ['DIRETOR', 'SETOR'], true)) {
            $userSid = (int)($user['secretaria_id'] ?? 0);
            $userSetorId = (int)($user['setor_id'] ?? 0);
            $userId = (int)$user['id'];
            $whereConditions[] = '(d.secretaria_id = :sid OR d.setor_id = :setor_id OR d.opened_by_user_id = :uid1 OR d.assigned_user_id = :uid2)';
            $params['sid'] = $userSid;
            $params['setor_id'] = $userSetorId;
            $params['uid1'] = $userId;
            $params['uid2'] = $userId;
        } elseif ($role === 'TECNICO') {
            $whereConditions[] = 'd.assigned_user_id = :uid';
            $params['uid'] = (int)$user['id'];
        }

        $whereClause = '';
        if ($whereConditions) {
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
        }

        // Estatísticas gerais
        $stats = [
            'total' => (int)DB::query("SELECT COUNT(*) AS c FROM demandas d $whereClause", $params)->fetch()['c'],
            'abertas' => (int)DB::query("SELECT COUNT(*) AS c FROM demandas d $whereClause " . ($whereClause ? 'AND' : 'WHERE') . " d.status = 'ABERTA'", $params)->fetch()['c'],
            'atrasadas' => (int)DB::query("SELECT COUNT(*) AS c FROM demandas d $whereClause " . ($whereClause ? 'AND' : 'WHERE') . " d.sla_status = 'ATRASADO'", $params)->fetch()['c'],
            'em_risco' => (int)DB::query("SELECT COUNT(*) AS c FROM demandas d $whereClause " . ($whereClause ? 'AND' : 'WHERE') . " d.sla_status = 'EM_RISCO'", $params)->fetch()['c'],
        ];

        // Por status
        $byStatus = DB::query(
            "SELECT status, COUNT(*) AS total
             FROM demandas d
             $whereClause
             GROUP BY status
             ORDER BY total DESC",
            $params
        )->fetchAll();

        // Por secretaria (regras específicas)
        if ($isExec) {
            $bySecretaria = DB::query(
                'SELECT sec.name AS label, COUNT(*) AS total
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 GROUP BY sec.name
                 ORDER BY total DESC
                 LIMIT 10'
            )->fetchAll();
        } elseif ($role === 'SECRETARIO') {
            $bySecretaria = DB::query(
                'SELECT sec.name AS label, COUNT(*) AS total
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 WHERE d.secretaria_id = :sid OR d.opened_by_user_id = :uid
                 GROUP BY sec.name
                 ORDER BY total DESC
                 LIMIT 10',
                ['sid' => (int)($user['secretaria_id'] ?? 0), 'uid' => (int)$user['id']]
            )->fetchAll();
        } elseif (in_array($role, ['DIRETOR', 'SETOR'], true)) {
            $bySecretaria = DB::query(
                'SELECT sec.name AS label, COUNT(*) AS total
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 WHERE d.secretaria_id = :sid OR d.setor_id = :setor_id OR d.opened_by_user_id = :uid OR d.assigned_user_id = :uid
                 GROUP BY sec.name
                 ORDER BY total DESC
                 LIMIT 10',
                ['sid' => (int)($user['secretaria_id'] ?? 0), 'setor_id' => (int)($user['setor_id'] ?? 0), 'uid' => (int)$user['id']]
            )->fetchAll();
        } elseif ($role === 'TECNICO') {
            $bySecretaria = DB::query(
                'SELECT sec.name AS label, COUNT(*) AS total
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 WHERE d.assigned_user_id = :uid
                 GROUP BY sec.name
                 ORDER BY total DESC
                 LIMIT 10',
                ['uid' => (int)$user['id']]
            )->fetchAll();
        } else {
            $bySecretaria = [];
        }

        // Por prioridade (aplica o mesmo filtro)
        $byPriority = DB::query(
            "SELECT priority AS label, COUNT(*) AS total
             FROM demandas d
             $whereClause
             GROUP BY priority
             ORDER BY total DESC",
            $params
        )->fetchAll();

        $secretariaMonthly = [
            'months' => [],
            'series' => [],
        ];

        $months = [];
        $start = (new \DateTimeImmutable('first day of this month'))->modify('-5 months');
        for ($i = 0; $i < 6; $i++) {
            $months[] = $start->modify('+' . $i . ' months')->format('Y-m');
        }
        $secretariaMonthly['months'] = $months;

        $startDate = $start->format('Y-m-01 00:00:00');

        $secretariaSeries = [];

        if ($isExec) {
            $topSecs = DB::query(
                'SELECT d.secretaria_id AS sid, COALESCE(sec.name, "Sem secretaria") AS name, COUNT(*) AS total
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 WHERE d.created_at >= :start
                 GROUP BY d.secretaria_id, name
                 ORDER BY total DESC
                 LIMIT 3',
                ['start' => $startDate]
            )->fetchAll();

            $secIds = array_values(array_filter(array_map(fn ($r) => (int)($r['sid'] ?? 0), $topSecs)));
            if ($secIds) {
                $in = implode(',', array_fill(0, count($secIds), '?'));
                $rows = DB::query(
                    'SELECT DATE_FORMAT(d.created_at, "%Y-%m") AS ym, d.secretaria_id AS sid, COUNT(*) AS total
                     FROM demandas d
                     WHERE d.created_at >= ? AND d.secretaria_id IN (' . $in . ')
                     GROUP BY ym, sid
                     ORDER BY ym ASC',
                    array_merge([$startDate], $secIds)
                )->fetchAll();

                $map = [];
                foreach ($rows as $r) {
                    $ym = (string)($r['ym'] ?? '');
                    $sid = (int)($r['sid'] ?? 0);
                    $map[$sid][$ym] = (int)($r['total'] ?? 0);
                }

                foreach ($topSecs as $sec) {
                    $sid = (int)($sec['sid'] ?? 0);
                    $name = (string)($sec['name'] ?? '');
                    $data = [];
                    foreach ($months as $m) {
                        $data[] = (int)($map[$sid][$m] ?? 0);
                    }
                    $secretariaSeries[] = ['label' => $name, 'data' => $data];
                }
            }
        } elseif ($role === 'SECRETARIO') {
            $sid = (int)($user['secretaria_id'] ?? 0);
            if ($sid > 0) {
                $rows = DB::query(
                    'SELECT DATE_FORMAT(d.created_at, "%Y-%m") AS ym, COUNT(*) AS total
                     FROM demandas d
                     WHERE d.created_at >= :start AND (d.secretaria_id = :sid OR d.opened_by_user_id = :uid)
                     GROUP BY ym
                     ORDER BY ym ASC',
                    ['start' => $startDate, 'sid' => $sid, 'uid' => (int)$user['id']]
                )->fetchAll();

                $map = [];
                foreach ($rows as $r) {
                    $map[(string)($r['ym'] ?? '')] = (int)($r['total'] ?? 0);
                }

                $name = (string)DB::query('SELECT name FROM secretarias WHERE id = :sid', ['sid' => $sid])->fetch()['name'];
                $data = [];
                foreach ($months as $m) {
                    $data[] = (int)($map[$m] ?? 0);
                }
                $secretariaSeries[] = ['label' => $name !== '' ? $name : 'Minha secretaria', 'data' => $data];
            }
        }

        $secretariaMonthly['series'] = $secretariaSeries;

        // Dados adicionais para Secretário: setores, diretores e técnicos da secretaria
        $setoresStats = [];
        $diretoresStats = [];
        $tecnicosStats = [];
        if ($role === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            $sid = (int)$user['secretaria_id'];
            // Estatísticas por setor
            $setoresStats = DB::query(
                'SELECT s.name AS label, COUNT(d.id) AS total
                 FROM setores s
                 LEFT JOIN demandas d ON d.setor_id = s.id
                 WHERE s.secretaria_id = :sid
                 GROUP BY s.id, s.name
                 ORDER BY total DESC',
                ['sid' => $sid]
            )->fetchAll();

            // Estatísticas por diretor (usuários com papel DIRETOR da secretaria)
            $diretoresStats = DB::query(
                'SELECT u.name AS label, COUNT(d.id) AS total
                 FROM users u
                 LEFT JOIN roles r ON r.id = u.role_id
                 LEFT JOIN demandas d ON d.opened_by_user_id = u.id OR d.assigned_user_id = u.id
                 WHERE r.key = "DIRETOR" AND u.secretaria_id = :sid
                 GROUP BY u.id, u.name
                 ORDER BY total DESC',
                ['sid' => $sid]
            )->fetchAll();

            // Estatísticas por técnico (usuários com papel TECNICO da secretaria)
            $tecnicosStats = DB::query(
                'SELECT u.name AS label, COUNT(d.id) AS total
                 FROM users u
                 LEFT JOIN roles r ON r.id = u.role_id
                 LEFT JOIN demandas d ON d.assigned_user_id = u.id
                 WHERE r.key = "TECNICO" AND u.secretaria_id = :sid
                 GROUP BY u.id, u.name
                 ORDER BY total DESC',
                ['sid' => $sid]
            )->fetchAll();
        }

        $this->render('dashboard/index', [
            'stats' => $stats,
            'byStatus' => $byStatus,
            'bySecretaria' => $bySecretaria,
            'byPriority' => $byPriority,
            'secretariaMonthly' => $secretariaMonthly,
            'isExec' => $isExec,
            'setoresStats' => $setoresStats,
            'diretoresStats' => $diretoresStats,
            'tecnicosStats' => $tecnicosStats,
        ]);
    }
}

