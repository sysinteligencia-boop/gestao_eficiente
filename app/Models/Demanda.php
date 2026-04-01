<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;
use App\Core\SLAEngine;
use App\Core\Workflow;
use DateTimeImmutable;

/**
 * Model que encapsula operações sobre `demandas` (tickets): consultas,
 * paginação, criação, roteamento, atribuição e cálculo de SLA.
 */
final class Demanda
{
    /** Retorna secretaria de origem registrada no histórico de criação, se houver. */
    public static function originSecretariaIdFromHistory(int $demandaId): ?int
    {
        $row = DB::query(
            'SELECT CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.origin.secretaria_id")) AS UNSIGNED) AS origin_sid
             FROM historico h
             WHERE h.demanda_id = :id AND h.action = "DEMANDA_CRIADA"
             ORDER BY h.id ASC
             LIMIT 1',
            ['id' => $demandaId]
        )->fetch();

        if (!$row) {
            return null;
        }

        $v = $row['origin_sid'] ?? null;
        if ($v === null) {
            return null;
        }
        return (int)$v;
    }

    /** Retorna secretaria atualmente responsável pelo processamento da demanda. */
    public static function currentHandlingSecretariaId(int $demandaId, ?int $fallbackSecretariaId): ?int
    {
        $row = DB::query(
            'SELECT
                COALESCE(
                    CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.to_secretaria_id")) AS UNSIGNED),
                    CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.secretaria_id")) AS UNSIGNED)
                ) AS to_sid
             FROM historico h
             WHERE h.demanda_id = :id AND h.action = "ROTEAMENTO"
             ORDER BY h.id DESC
             LIMIT 1',
            ['id' => $demandaId]
        )->fetch();

        if ($row && $row['to_sid'] !== null && $row['to_sid'] !== '') {
            return (int)$row['to_sid'];
        }

        return $fallbackSecretariaId;
    }

    /** Retorna mapa de prioridades (label e classe de badge). */
    public static function priorities(): array
    {
        return [
            'SEM' => ['label' => 'Sem prioridade', 'badge' => 'bg-primary'],
            'BAIXA' => ['label' => 'Baixa', 'badge' => 'bg-success'],
            'MEDIA' => ['label' => 'Média', 'badge' => 'bg-warning text-dark'],
            'ALTA' => ['label' => 'Alta', 'badge' => 'bg-orange text-white'],
            'URGENTE' => ['label' => 'Urgente', 'badge' => 'bg-danger'],
        ];
    }

    /** Lista demandas aplicando filtros simples (limite 200). */
    public static function list(array $filters = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(d.title LIKE :q OR d.description LIKE :q OR d.code LIKE :q)';
            $params['q'] = '%' . trim((string)$filters['q']) . '%';
        }
        if (!empty($filters['status'])) {
            $where[] = 'd.status = :status';
            $params['status'] = (string)$filters['status'];
        }
        if (!empty($filters['prioridade'])) {
            $where[] = 'd.priority = :priority';
            $params['priority'] = (string)$filters['prioridade'];
        }
        if (!empty($filters['secretaria_id'])) {
            $where[] = 'd.secretaria_id = :secretaria_id';
            $params['secretaria_id'] = (int)$filters['secretaria_id'];
        }
        if (!empty($filters['unidade_id'])) {
            $where[] = 'd.unidade_id = :unidade_id';
            $params['unidade_id'] = (int)$filters['unidade_id'];
        }
        if (!empty($filters['tecnico_id'])) {
            $where[] = 'd.assigned_user_id = :assigned_user_id';
            $params['assigned_user_id'] = (int)$filters['tecnico_id'];
        }
        if (!empty($filters['sla_status'])) {
            $where[] = 'd.sla_status = :sla_status';
            $params['sla_status'] = (string)$filters['sla_status'];
        }
        if (!empty($filters['opened_by_user_id'])) {
            $where[] = 'd.opened_by_user_id = :opened_by_user_id';
            $params['opened_by_user_id'] = (int)$filters['opened_by_user_id'];
        }

        $sql = '
            SELECT d.id, d.code, d.opened_by_user_id, d.assigned_user_id, d.title, d.status, d.priority, d.sla_due_at, d.sla_status, d.created_at,
                   sec.name AS secretaria_name,
                   c.name AS categoria_name,
                   sc.name AS subcategoria_name,
                   u.name AS opened_by_name,
                   tech.name AS technician_name
            FROM demandas d
            JOIN users u ON u.id = d.opened_by_user_id
            LEFT JOIN users tech ON tech.id = d.assigned_user_id
            LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
            LEFT JOIN categorias c ON c.id = d.categoria_id
            LEFT JOIN subcategorias sc ON sc.id = d.subcategoria_id
        ';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY d.created_at DESC LIMIT 200';

        return DB::query($sql, $params)->fetchAll();
    }

    /** Pagina resultados de demandas retornando items e total. */
    public static function paginate(array $filters, int $page, int $perPage): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(d.title LIKE :q OR d.description LIKE :q OR d.code LIKE :q)';
            $params['q'] = '%' . trim((string)$filters['q']) . '%';
        }
        if (!empty($filters['status'])) {
            $where[] = 'd.status = :status';
            $params['status'] = (string)$filters['status'];
        }
        if (!empty($filters['prioridade'])) {
            $where[] = 'd.priority = :priority';
            $params['priority'] = (string)$filters['prioridade'];
        }
        if (!empty($filters['secretaria_id'])) {
            $where[] = 'd.secretaria_id = :secretaria_id';
            $params['secretaria_id'] = (int)$filters['secretaria_id'];
        }
        if (!empty($filters['unidade_id'])) {
            $where[] = 'd.unidade_id = :unidade_id';
            $params['unidade_id'] = (int)$filters['unidade_id'];
        }
        if (!empty($filters['tecnico_id'])) {
            $where[] = 'd.assigned_user_id = :assigned_user_id';
            $params['assigned_user_id'] = (int)$filters['tecnico_id'];
        }
        if (!empty($filters['sla_status'])) {
            $where[] = 'd.sla_status = :sla_status';
            $params['sla_status'] = (string)$filters['sla_status'];
        }
        if (!empty($filters['opened_by_user_id'])) {
            $where[] = 'd.opened_by_user_id = :opened_by_user_id';
            $params['opened_by_user_id'] = (int)$filters['opened_by_user_id'];
        }

        $countSql = 'SELECT COUNT(*) AS total FROM demandas d';
        if ($where) {
            $countSql .= ' WHERE ' . implode(' AND ', $where);
        }
        $total = (int)(DB::query($countSql, $params)->fetch()['total'] ?? 0);

        $page = max(1, $page);
        $perPage = max(1, min(200, $perPage));
        $offset = ($page - 1) * $perPage;
        $limit = $perPage;

        $sql = '
            SELECT d.id, d.code, d.opened_by_user_id, d.assigned_user_id, d.title, d.status, d.priority, d.sla_due_at, d.sla_status, d.created_at,
                   sec.name AS secretaria_name,
                   c.name AS categoria_name,
                   sc.name AS subcategoria_name,
                   u.name AS opened_by_name,
                   tech.name AS technician_name
            FROM demandas d
            JOIN users u ON u.id = d.opened_by_user_id
            LEFT JOIN users tech ON tech.id = d.assigned_user_id
            LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
            LEFT JOIN categorias c ON c.id = d.categoria_id
            LEFT JOIN subcategorias sc ON sc.id = d.subcategoria_id
        ';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY d.created_at DESC';
        $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        return [
            'items' => DB::query($sql, $params)->fetchAll(),
            'total' => $total,
        ];
    }

    public static function listForSecretariaAndOwner(int $secretariaId, int $ownerUserId, array $filters = []): array
    {
        $where = [];
        $params = [
            'watch_sid_current' => $secretariaId,
            'watch_sid_origin' => $secretariaId,
            'watch_sid_route_a' => $secretariaId,
            'owner_uid' => $ownerUserId,
        ];

        $where[] = '(
            d.secretaria_id = :watch_sid_current
            OR EXISTS (
                SELECT 1
                FROM historico h
                WHERE h.demanda_id = d.id
                  AND h.action = "DEMANDA_CRIADA"
                  AND CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.origin.secretaria_id")) AS UNSIGNED) = :watch_sid_origin
            )
            OR EXISTS (
                SELECT 1
                FROM historico h2
                WHERE h2.demanda_id = d.id
                  AND h2.action = "ROTEAMENTO"
                  AND COALESCE(
                        CAST(JSON_UNQUOTE(JSON_EXTRACT(h2.meta_json, "$.to_secretaria_id")) AS UNSIGNED),
                        CAST(JSON_UNQUOTE(JSON_EXTRACT(h2.meta_json, "$.secretaria_id")) AS UNSIGNED)
                      ) = :watch_sid_route_a
            )
            OR d.opened_by_user_id = :owner_uid
        )';

        if (!empty($filters['q'])) {
            $where[] = '(d.title LIKE :q OR d.description LIKE :q OR d.code LIKE :q)';
            $params['q'] = '%' . trim((string)$filters['q']) . '%';
        }
        if (!empty($filters['status'])) {
            $where[] = 'd.status = :status';
            $params['status'] = (string)$filters['status'];
        }
        if (!empty($filters['prioridade'])) {
            $where[] = 'd.priority = :priority';
            $params['priority'] = (string)$filters['prioridade'];
        }
        if (!empty($filters['secretaria_id'])) {
            $where[] = 'd.secretaria_id = :secretaria_id';
            $params['secretaria_id'] = (int)$filters['secretaria_id'];
        }
        if (!empty($filters['unidade_id'])) {
            $where[] = 'd.unidade_id = :unidade_id';
            $params['unidade_id'] = (int)$filters['unidade_id'];
        }
        if (!empty($filters['tecnico_id'])) {
            $where[] = 'd.assigned_user_id = :assigned_user_id';
            $params['assigned_user_id'] = (int)$filters['tecnico_id'];
        }
        if (!empty($filters['sla_status'])) {
            $where[] = 'd.sla_status = :sla_status';
            $params['sla_status'] = (string)$filters['sla_status'];
        }

        $sql = '
            SELECT d.id, d.code, d.opened_by_user_id, d.assigned_user_id, d.title, d.status, d.priority, d.sla_due_at, d.sla_status, d.created_at,
                   sec.name AS secretaria_name,
                   c.name AS categoria_name,
                   sc.name AS subcategoria_name,
                   u.name AS opened_by_name,
                   tech.name AS technician_name
            FROM demandas d
            JOIN users u ON u.id = d.opened_by_user_id
            LEFT JOIN users tech ON tech.id = d.assigned_user_id
            LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
            LEFT JOIN categorias c ON c.id = d.categoria_id
            LEFT JOIN subcategorias sc ON sc.id = d.subcategoria_id
        ';

        $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY d.created_at DESC LIMIT 200';

        return DB::query($sql, $params)->fetchAll();
    }

    public static function paginateForSecretariaAndOwner(int $secretariaId, int $ownerUserId, array $filters, int $page, int $perPage): array
    {
        $where = [];
        $params = [
            'watch_sid' => $secretariaId,
            'owner_uid' => $ownerUserId,
        ];

        // Secretário vê:
        // 1. Demandas que ele criou
        // 2. Demandas atribuídas a técnicos da sua secretaria
        // 3. Demandas com diretores da sua secretaria como opened_by ou assigned
        // 4. Demandas roteadas para sua secretaria (encaminhadas)
        $where[] = '(
            d.opened_by_user_id = :owner_uid
            OR EXISTS (
                SELECT 1 FROM users ut
                JOIN roles rt ON rt.id = ut.role_id
                WHERE ut.id = d.assigned_user_id
                  AND rt.key = "TECNICO"
                  AND ut.secretaria_id = :watch_sid
            )
            OR EXISTS (
                SELECT 1 FROM users ud
                JOIN roles rd ON rd.id = ud.role_id
                WHERE ud.id = d.opened_by_user_id
                  AND rd.key = "DIRETOR"
                  AND ud.secretaria_id = :watch_sid2
            )
            OR EXISTS (
                SELECT 1 FROM users ud2
                JOIN roles rd2 ON rd2.id = ud2.role_id
                WHERE ud2.id = d.assigned_user_id
                  AND rd2.key = "DIRETOR"
                  AND ud2.secretaria_id = :watch_sid3
            )
            OR EXISTS (
                SELECT 1 FROM historico h
                WHERE h.demanda_id = d.id
                  AND h.action = "ROTEAMENTO"
                  AND CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.to_secretaria_id")) AS UNSIGNED) = :routed_sid
            )
        )';
        $params['watch_sid2'] = $secretariaId;
        $params['watch_sid3'] = $secretariaId;
        $params['routed_sid'] = $secretariaId;

        if (!empty($filters['q'])) {
            $where[] = '(d.title LIKE :q OR d.description LIKE :q OR d.code LIKE :q)';
            $params['q'] = '%' . trim((string)$filters['q']) . '%';
        }
        if (!empty($filters['status'])) {
            $where[] = 'd.status = :status';
            $params['status'] = (string)$filters['status'];
        }
        if (!empty($filters['prioridade'])) {
            $where[] = 'd.priority = :priority';
            $params['priority'] = (string)$filters['prioridade'];
        }
        if (!empty($filters['secretaria_id'])) {
            $where[] = 'd.secretaria_id = :secretaria_id';
            $params['secretaria_id'] = (int)$filters['secretaria_id'];
        }
        if (!empty($filters['unidade_id'])) {
            $where[] = 'd.unidade_id = :unidade_id';
            $params['unidade_id'] = (int)$filters['unidade_id'];
        }
        if (!empty($filters['tecnico_id'])) {
            $where[] = 'd.assigned_user_id = :assigned_user_id';
            $params['assigned_user_id'] = (int)$filters['tecnico_id'];
        }
        if (!empty($filters['sla_status'])) {
            $where[] = 'd.sla_status = :sla_status';
            $params['sla_status'] = (string)$filters['sla_status'];
        }

        $countSql = 'SELECT COUNT(*) AS total FROM demandas d WHERE ' . implode(' AND ', $where);
        $total = (int)(DB::query($countSql, $params)->fetch()['total'] ?? 0);

        $page = max(1, $page);
        $perPage = max(1, min(200, $perPage));
        $offset = ($page - 1) * $perPage;
        $limit = $perPage;

        $sql = '
            SELECT d.id, d.code, d.opened_by_user_id, d.assigned_user_id, d.title, d.status, d.priority, d.sla_due_at, d.sla_status, d.created_at,
                   sec.name AS secretaria_name,
                   c.name AS categoria_name,
                   sc.name AS subcategoria_name,
                   u.name AS opened_by_name,
                   tech.name AS technician_name
            FROM demandas d
            JOIN users u ON u.id = d.opened_by_user_id
            LEFT JOIN users tech ON tech.id = d.assigned_user_id
            LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
            LEFT JOIN categorias c ON c.id = d.categoria_id
            LEFT JOIN subcategorias sc ON sc.id = d.subcategoria_id
        ';

        $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY d.created_at DESC';
        $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset;

        return [
            'items' => DB::query($sql, $params)->fetchAll(),
            'total' => $total,
        ];
    }

    public static function listForSecretariaWatcher(int $secretariaId, array $filters = []): array
    {
        $where = [];
        $params = [
            'watch_sid_current' => $secretariaId,
            'watch_sid_origin' => $secretariaId,
            'watch_sid_route_a' => $secretariaId,
        ];

        $where[] = '(
            d.secretaria_id = :watch_sid_current
            OR EXISTS (
                SELECT 1
                FROM historico h
                WHERE h.demanda_id = d.id
                  AND h.action = "DEMANDA_CRIADA"
                  AND CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.origin.secretaria_id")) AS UNSIGNED) = :watch_sid_origin
            )
            OR EXISTS (
                SELECT 1
                FROM historico h2
                WHERE h2.demanda_id = d.id
                  AND h2.action = "ROTEAMENTO"
                  AND COALESCE(
                        CAST(JSON_UNQUOTE(JSON_EXTRACT(h2.meta_json, "$.to_secretaria_id")) AS UNSIGNED),
                        CAST(JSON_UNQUOTE(JSON_EXTRACT(h2.meta_json, "$.secretaria_id")) AS UNSIGNED)
                      ) = :watch_sid_route_a
            )
        )';

        if (!empty($filters['q'])) {
            $where[] = '(d.title LIKE :q OR d.description LIKE :q OR d.code LIKE :q)';
            $params['q'] = '%' . trim((string)$filters['q']) . '%';
        }
        if (!empty($filters['status'])) {
            $where[] = 'd.status = :status';
            $params['status'] = (string)$filters['status'];
        }
        if (!empty($filters['prioridade'])) {
            $where[] = 'd.priority = :priority';
            $params['priority'] = (string)$filters['prioridade'];
        }
        if (!empty($filters['secretaria_id'])) {
            $where[] = 'd.secretaria_id = :secretaria_id';
            $params['secretaria_id'] = (int)$filters['secretaria_id'];
        }
        if (!empty($filters['tecnico_id'])) {
            $where[] = 'd.assigned_user_id = :assigned_user_id';
            $params['assigned_user_id'] = (int)$filters['tecnico_id'];
        }
        if (!empty($filters['sla_status'])) {
            $where[] = 'd.sla_status = :sla_status';
            $params['sla_status'] = (string)$filters['sla_status'];
        }

        $sql = '
            SELECT d.id, d.code, d.opened_by_user_id, d.assigned_user_id, d.title, d.status, d.priority, d.sla_due_at, d.sla_status, d.created_at,
                   sec.name AS secretaria_name,
                   c.name AS categoria_name,
                   sc.name AS subcategoria_name,
                   u.name AS opened_by_name,
                   tech.name AS technician_name
            FROM demandas d
            JOIN users u ON u.id = d.opened_by_user_id
            LEFT JOIN users tech ON tech.id = d.assigned_user_id
            LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
            LEFT JOIN categorias c ON c.id = d.categoria_id
            LEFT JOIN subcategorias sc ON sc.id = d.subcategoria_id
        ';

        $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY d.created_at DESC LIMIT 200';

        return DB::query($sql, $params)->fetchAll();
    }

    /** Busca demanda por id com joins para nomes relacionados. */
    public static function findById(int $id): ?array
    {
        $row = DB::query(
            'SELECT d.*,
                    sec.name AS secretaria_name,
                    s.name AS setor_name,
                    un.name AS unidade_name,
                    c.name AS categoria_name,
                    sc.name AS subcategoria_name,
                    u.name AS opened_by_name,
                    tech.name AS technician_name
             FROM demandas d
             JOIN users u ON u.id = d.opened_by_user_id
             LEFT JOIN users tech ON tech.id = d.assigned_user_id
             LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
             LEFT JOIN setores s ON s.id = d.setor_id
             LEFT JOIN unidades un ON un.id = d.unidade_id
             LEFT JOIN categorias c ON c.id = d.categoria_id
             LEFT JOIN subcategorias sc ON sc.id = d.subcategoria_id
             WHERE d.id = :id
             LIMIT 1',
            ['id' => $id]
        )->fetch();
        return $row ?: null;
    }

    /** Cria nova demanda, calcula SLA e retorna id inserido. */
    public static function create(array $data): int
    {
        $openedAt = new DateTimeImmutable('now');
        $secretariaId = $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null;
        $categoriaId = $data['categoria_id'] !== '' ? (int)$data['categoria_id'] : null;
        $subcategoriaId = $data['subcategoria_id'] !== '' ? (int)$data['subcategoria_id'] : null;

        $dueAt = SLAEngine::computeDueAt($secretariaId, $categoriaId, $subcategoriaId, $openedAt);
        $slaStatus = SLAEngine::computeSlaStatus($dueAt?->format('Y-m-d H:i:s'), null);

        $code = self::generateCode($openedAt);

        DB::query(
            'INSERT INTO demandas (
                code, opened_by_user_id, secretaria_id, setor_id, unidade_id,
                categoria_id, subcategoria_id, title, description,
                status, priority,
                sla_due_at, sla_status,
                created_at, updated_at
             ) VALUES (
                :code, :opened_by_user_id, :secretaria_id, :setor_id, :unidade_id,
                :categoria_id, :subcategoria_id, :title, :description,
                :status, :priority,
                :sla_due_at, :sla_status,
                :created_at, :updated_at
             )',
            [
                'code' => $code,
                'opened_by_user_id' => (int)$data['opened_by_user_id'],
                'secretaria_id' => $secretariaId,
                'setor_id' => $data['setor_id'] !== '' ? (int)$data['setor_id'] : null,
                'unidade_id' => $data['unidade_id'] !== '' ? (int)$data['unidade_id'] : null,
                'categoria_id' => $categoriaId,
                'subcategoria_id' => $subcategoriaId,
                'title' => trim((string)$data['title']),
                'description' => trim((string)$data['description']),
                'status' => Workflow::STATUS_ABERTA,
                'priority' => (string)($data['priority'] ?? 'SEM'),
                'sla_due_at' => $dueAt?->format('Y-m-d H:i:s'),
                'sla_status' => $slaStatus,
                'created_at' => $openedAt->format('Y-m-d H:i:s'),
                'updated_at' => $openedAt->format('Y-m-d H:i:s'),
            ]
        );

        return (int)DB::pdo()->lastInsertId();
    }

    /** Gera código sequencial diário para a demanda. */
    private static function generateCode(DateTimeImmutable $now): string
    {
        $prefix = $now->format('Ymd');
        $seq = (int)DB::query(
            'SELECT COUNT(*) AS c FROM demandas WHERE code LIKE :p',
            ['p' => $prefix . '%']
        )->fetch()['c'];
        $seq++;
        return $prefix . '-' . str_pad((string)$seq, 4, '0', STR_PAD_LEFT);
    }

    /** Atualiza prioridade da demanda. */
    public static function setPriority(int $id, string $priority): void
    {
        DB::query(
            'UPDATE demandas SET priority = :p, updated_at = NOW() WHERE id = :id',
            ['id' => $id, 'p' => $priority]
        );
    }

    /** Atualiza campos editáveis (title, description). */
    public static function updateDetails(int $id, array $data): void
    {
        $fields = [];
        $params = ['id' => $id];

        if (isset($data['title'])) {
            $fields[] = 'title = :title';
            $params['title'] = trim((string)$data['title']);
        }
        if (isset($data['description'])) {
            $fields[] = 'description = :description';
            $params['description'] = trim((string)$data['description']);
        }

        if (empty($fields)) {
            return;
        }

        DB::query(
            'UPDATE demandas SET ' . implode(', ', $fields) . ', updated_at = NOW() WHERE id = :id',
            $params
        );
    }

    /** Registra despacho de secretaria (texto e usuário). */
    public static function dispatchSecretaria(int $id, int $userId, string $text): void
    {
        DB::query(
            'UPDATE demandas
             SET secretaria_dispatch_user_id = :uid,
                 secretaria_dispatch_text = :txt,
                 secretaria_dispatch_at = NOW(),
                 updated_at = NOW()
             WHERE id = :id',
            ['id' => $id, 'uid' => $userId, 'txt' => $text]
        );
    }

    /** Atribui (ou remove) técnico responsável pela demanda. */
    public static function assignTechnician(int $id, ?int $technicianUserId): void
    {
        DB::query(
            'UPDATE demandas SET assigned_user_id = :uid, updated_at = NOW() WHERE id = :id',
            ['id' => $id, 'uid' => $technicianUserId]
        );
    }

    /** Altera status da demanda, calcula SLA e registra resolved_at quando aplicável. */
    public static function changeStatus(int $id, string $status, ?string $resolutionTag = null): void
    {
        $resolvedAt = null;
        if (in_array($status, [Workflow::STATUS_RESOLVIDA, Workflow::STATUS_CANCELADA], true)) {
            $resolvedAt = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s');
        }

        $dueAt = DB::query('SELECT sla_due_at FROM demandas WHERE id = :id', ['id' => $id])->fetch();
        $slaStatus = SLAEngine::computeSlaStatus($dueAt['sla_due_at'] ?? null, $resolvedAt);

        DB::query(
            'UPDATE demandas
             SET status = :s,
                 resolution_tag = :rt,
                 resolved_at = COALESCE(:resolved_at, resolved_at),
                 sla_status = :sla_status,
                 updated_at = NOW()
             WHERE id = :id',
            [
                'id' => $id,
                's' => $status,
                'rt' => $resolutionTag,
                'resolved_at' => $resolvedAt,
                'sla_status' => $slaStatus,
            ]
        );
    }

    /** Atualiza data de vencimento do SLA e recalcula status. */
    public static function updateSlaDueAt(int $id, ?string $dueAt): void
    {
        $resolved = DB::query('SELECT resolved_at FROM demandas WHERE id = :id', ['id' => $id])->fetch();
        $resolvedAt = $resolved['resolved_at'] ?? null;
        $slaStatus = SLAEngine::computeSlaStatus($dueAt, is_string($resolvedAt) ? $resolvedAt : null);

        DB::query(
            'UPDATE demandas
             SET sla_due_at = :due,
                 sla_status = :sla_status,
                 updated_at = NOW()
             WHERE id = :id',
            [
                'id' => $id,
                'due' => $dueAt,
                'sla_status' => $slaStatus,
            ]
        );
    }
}
