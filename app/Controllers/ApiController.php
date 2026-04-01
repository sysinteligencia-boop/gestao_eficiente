<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\Request;
use App\Models\Categoria;
use App\Models\Demanda;
use App\Models\Secretaria;
use App\Models\Setor;
use App\Models\Subcategoria;
use App\Models\Unidade;

/**
 * Endpoints API JSON usados pelo frontend (ajax).
 */
final class ApiController extends Controller
{
    /** Retorna dados do usuário autenticado. */
    public function me(Request $request, array $params = []): void
    {
        $this->json(['ok' => true, 'user' => Auth::user()]);
    }

    /** Lista todas as secretarias. */
    public function secretarias(Request $request, array $params = []): void
    {
        $this->json(['ok' => true, 'items' => Secretaria::listAll()]);
    }

    /** Lista setores por secretaria (id). */
    public function setoresBySecretaria(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->json(['ok' => true, 'items' => Setor::listBySecretaria($id)]);
    }

    /** Lista unidades por setor (id). */
    public function unidadesBySetor(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->json(['ok' => true, 'items' => Unidade::listBySetor($id)]);
    }
    
    /** Lista técnicos por setor (id). */
    public function tecnicosBySetor(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->json(['ok' => true, 'items' => \App\Models\User::listTechniciansBySetor($id)]);
    }

    /** Lista técnicos por secretaria (id). */
    public function tecnicosBySecretaria(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->json(['ok' => true, 'items' => \App\Models\User::listTechniciansBySecretaria($id)]);
    }

    /** Lista todas as categorias ativas. */
    public function categorias(Request $request, array $params = []): void
    {
        $this->json(['ok' => true, 'items' => Categoria::listAll()]);
    }

    /** Lista subcategorias por categoria (id). */
    public function subcategoriasByCategoria(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->json(['ok' => true, 'items' => Subcategoria::listByCategoria($id)]);
    }

    /** Sugere categoria/subcategoria a partir de texto livre. */
    public function suggestCategoria(Request $request, array $params = []): void
    {
        $text = mb_strtolower(trim((string)$request->input('text', '')));
        if ($text === '') {
            $this->json(['ok' => true, 'suggestion' => null]);
            return;
        }

        $row = DB::query(
            'SELECT c.id AS categoria_id, c.name AS categoria_name, sc.id AS subcategoria_id, sc.name AS subcategoria_name,
                    (CASE
                        WHEN :t LIKE CONCAT("%", sc.name, "%") THEN 3
                        WHEN :t LIKE CONCAT("%", c.name, "%") THEN 2
                        ELSE 0
                    END) AS score
             FROM categorias c
             LEFT JOIN subcategorias sc ON sc.categoria_id = c.id AND sc.is_active = 1
             WHERE c.is_active = 1
             ORDER BY score DESC
             LIMIT 1',
            ['t' => $text]
        )->fetch();

        if (!$row || (int)$row['score'] === 0) {
            $this->json(['ok' => true, 'suggestion' => null]);
            return;
        }

        $this->json([
            'ok' => true,
            'suggestion' => [
                'categoria_id' => (int)($row['categoria_id'] ?? 0),
                'categoria_name' => (string)($row['categoria_name'] ?? ''),
                'subcategoria_id' => $row['subcategoria_id'] !== null ? (int)$row['subcategoria_id'] : null,
                'subcategoria_name' => (string)($row['subcategoria_name'] ?? ''),
            ],
        ]);
    }

    /** Retorna lista de demandas conforme filtros (API). */
    public function demandas(Request $request, array $params = []): void
    {
        $filters = [
            'q' => (string)$request->input('q', ''),
            'status' => (string)$request->input('status', ''),
            'prioridade' => (string)$request->input('prioridade', ''),
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'tecnico_id' => (string)$request->input('tecnico_id', ''),
            'sla_status' => (string)$request->input('sla_status', ''),
        ];
        $user = \App\Core\Auth::user();
        if ($user && (string)$user['role_key'] === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            $this->json(['ok' => true, 'items' => Demanda::listForSecretariaWatcher((int)$user['secretaria_id'], $filters)]);
            return;
        }
        if ($user && (string)$user['role_key'] === 'TECNICO') {
            $filters['tecnico_id'] = (string)$user['id'];
        }
        if ($user && in_array((string)$user['role_key'], ['DIRETOR', 'SETOR'], true)) {
            $filters['opened_by_user_id'] = (int)$user['id'];
        }
        $this->json(['ok' => true, 'items' => Demanda::list($filters)]);
    }

    /** Retorna dados de uma demanda específica (API). */
    public function demanda(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $this->json(['ok' => true, 'item' => \App\Models\Demanda::findById($id)]);
    }

    /** Dados agregados para dashboard (charts). */
    public function dashboard(Request $request, array $params = []): void
    {
        $bySecretaria = DB::query(
            'SELECT COALESCE(sec.name, "Sem secretaria") AS label, COUNT(*) AS total
             FROM demandas d
             LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
             GROUP BY label
             ORDER BY total DESC'
        )->fetchAll();

        $byStatus = DB::query(
            'SELECT status AS label, COUNT(*) AS total
             FROM demandas
             GROUP BY status
             ORDER BY total DESC'
        )->fetchAll();

        $byPriority = DB::query(
            'SELECT priority AS label, COUNT(*) AS total
             FROM demandas
             GROUP BY priority
             ORDER BY total DESC'
        )->fetchAll();

        $this->json([
            'ok' => true,
            'charts' => [
                'bySecretaria' => $bySecretaria,
                'byStatus' => $byStatus,
                'byPriority' => $byPriority,
            ],
        ]);
    }

    /** Busca notificações recentes relevantes ao usuário. */
    public function notifications(Request $request, array $params = []): void
    {
        $user = \App\Core\Auth::user();
        if (!$user) {
            $this->json(['ok' => false, 'error' => 'Não autenticado.'], 401);
            return;
        }

        $role = (string)$user['role_key'];
        $userId = (int)$user['id'];
        $secId = (int)($user['secretaria_id'] ?? 0);

        $last = (int)($_SESSION['_notif_last_id'] ?? 0);
        $items = [];

        if (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            $rows = \App\Core\DB::query(
                'SELECT h.id, h.demanda_id, h.action, h.created_at, u.name AS actor_name
                 FROM historico h
                 LEFT JOIN users u ON u.id = h.user_id
                 WHERE h.id > :last
                 ORDER BY h.id DESC
                 LIMIT 10',
                ['last' => $last]
            )->fetchAll();
            $items = $rows;
        } elseif ($role === 'SECRETARIO' && $secId > 0) {
            $rows = \App\Core\DB::query(
                'SELECT h.id, h.demanda_id, h.action, h.created_at, u.name AS actor_name
                 FROM historico h
                 JOIN demandas d ON d.id = h.demanda_id
                 LEFT JOIN users u ON u.id = h.user_id
                 WHERE h.id > :last
                   AND (
                     d.secretaria_id = :sid
                     OR EXISTS (
                       SELECT 1 FROM historico h2
                       WHERE h2.demanda_id = d.id AND h2.action = "DEMANDA_CRIADA"
                         AND CAST(JSON_UNQUOTE(JSON_EXTRACT(h2.meta_json, "$.origin.secretaria_id")) AS UNSIGNED) = :sid2
                     )
                     OR EXISTS (
                       SELECT 1 FROM historico h3
                       WHERE h3.demanda_id = d.id AND h3.action = "ROTEAMENTO"
                         AND CAST(JSON_UNQUOTE(JSON_EXTRACT(h3.meta_json, "$.to_secretaria_id")) AS UNSIGNED) = :sid3
                     )
                   )
                 ORDER BY h.id DESC
                 LIMIT 10',
                ['last' => $last, 'sid' => $secId, 'sid2' => $secId, 'sid3' => $secId]
            )->fetchAll();
            $items = $rows;
        } elseif ($role === 'TECNICO') {
            $rows = \App\Core\DB::query(
                'SELECT h.id, h.demanda_id, h.action, h.created_at, u.name AS actor_name
                 FROM historico h
                 JOIN demandas d ON d.id = h.demanda_id
                 LEFT JOIN users u ON u.id = h.user_id
                 WHERE h.id > :last
                   AND d.assigned_user_id = :uid
                 ORDER BY h.id DESC
                 LIMIT 10',
                ['last' => $last, 'uid' => $userId]
            )->fetchAll();
            $items = $rows;
        } else {
            $rows = \App\Core\DB::query(
                'SELECT h.id, h.demanda_id, h.action, h.created_at, u.name AS actor_name
                 FROM historico h
                 JOIN demandas d ON d.id = h.demanda_id
                 LEFT JOIN users u ON u.id = h.user_id
                 WHERE h.id > :last
                   AND d.opened_by_user_id = :uid
                 ORDER BY h.id DESC
                 LIMIT 10',
                ['last' => $last, 'uid' => $userId]
            )->fetchAll();
            $items = $rows;
        }

        if ($items) {
            $maxId = max(array_map(fn ($r) => (int)$r['id'], $items));
            $_SESSION['_notif_last_id'] = max($last, $maxId);
        }

        foreach ($items as &$it) {
            $it['created_at_br'] = dt_br((string)($it['created_at'] ?? ''));
        }
        unset($it);

        $this->json([
            'ok' => true,
            'count' => count($items),
            'items' => $items,
        ]);
    }
}
