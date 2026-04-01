<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\Request;

/**
 * Controller do painel (dashboard) com estatísticas e gráficos resumidos.
 */
final class DashboardController extends Controller
{
    /** Renderiza a página inicial com estatísticas filtradas pelo papel do usuário. */
    public function index(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $role = (string)$user['role_key'];
        $isExec = in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true);

        $whereConditions = [];
        $queryParams = [];

        //  CONTROLE DE ACESSO
        if (!$isExec) {

            if ($role === 'SECRETARIO') {
                // Secretário vê:
                // 1. Demandas que ele criou
                // 2. Demandas atribuídas a técnicos da sua secretaria
                // 3. Demandas com diretores da sua secretaria como opened_by ou assigned
                // 4. Demandas roteadas para sua secretaria
                $whereConditions[] = '(
                    d.opened_by_user_id = :uid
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
                $queryParams['uid'] = (int)$user['id'];
                $queryParams['watch_sid'] = (int)$user['secretaria_id'];
                $queryParams['watch_sid2'] = (int)$user['secretaria_id'];
                $queryParams['watch_sid3'] = (int)$user['secretaria_id'];
                $queryParams['routed_sid'] = (int)$user['secretaria_id'];

            } elseif (in_array($role, ['DIRETOR', 'SETOR'], true)) {
                $whereConditions[] = '(d.secretaria_id = :sid OR d.setor_id = :setor_id OR d.opened_by_user_id = :uid1 OR d.assigned_user_id = :uid2)';
                $queryParams['sid'] = (int)$user['secretaria_id'];
                $queryParams['setor_id'] = (int)$user['setor_id'];
                $queryParams['uid1'] = (int)$user['id'];
                $queryParams['uid2'] = (int)$user['id'];

            } elseif ($role === 'TECNICO') {
                $whereConditions[] = 'd.assigned_user_id = :uid';
                $queryParams['uid'] = (int)$user['id'];
            }
        }

        $whereClause = $whereConditions
            ? 'WHERE ' . implode(' AND ', $whereConditions)
            : '';

        //  STATS
        $stats = [
            'total' => (int)DB::query(
                "SELECT COUNT(*) AS c FROM demandas d $whereClause",
                $queryParams
            )->fetch()['c'],

            'abertas' => (int)DB::query(
                "SELECT COUNT(*) AS c FROM demandas d $whereClause " .
                ($whereClause ? 'AND' : 'WHERE') . " d.status = 'ABERTA'",
                $queryParams
            )->fetch()['c'],

            'atrasadas' => (int)DB::query(
                "SELECT COUNT(*) AS c FROM demandas d $whereClause " .
                ($whereClause ? 'AND' : 'WHERE') . " d.sla_status = 'ATRASADO'",
                $queryParams
            )->fetch()['c'],

            'em_risco' => (int)DB::query(
                "SELECT COUNT(*) AS c FROM demandas d $whereClause " .
                ($whereClause ? 'AND' : 'WHERE') . " d.sla_status = 'EM_RISCO'",
                $queryParams
            )->fetch()['c'],
        ];

        //  POR STATUS
        $byStatus = DB::query(
            "SELECT status, COUNT(*) AS total
             FROM demandas d
             $whereClause
             GROUP BY status
             ORDER BY total DESC",
            $queryParams
        )->fetchAll();

        $homeBreakdown = [
            'title' => 'Por Secretaria',
            'rows' => [],
        ];

        if ($isExec) {
            $homeBreakdown['title'] = 'Por Secretaria';
            $homeBreakdown['rows'] = DB::query(
                'SELECT
                    d.secretaria_id AS id,
                    COALESCE(sec.name, "Sem secretaria") AS label,
                    COUNT(*) AS total,
                    SUM(CASE WHEN d.status NOT IN ("RESOLVIDA", "CANCELADA") THEN 1 ELSE 0 END) AS pendentes,
                    SUM(CASE WHEN d.status NOT IN ("RESOLVIDA", "CANCELADA") AND d.sla_status = "ATRASADO" THEN 1 ELSE 0 END) AS atrasadas,
                    SUM(CASE WHEN d.status NOT IN ("RESOLVIDA", "CANCELADA") AND d.sla_status = "EM_RISCO" THEN 1 ELSE 0 END) AS em_risco,
                    SUM(CASE WHEN d.status = "ABERTA" THEN 1 ELSE 0 END) AS abertas
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 GROUP BY d.secretaria_id, label
                 ORDER BY pendentes DESC, atrasadas DESC, em_risco DESC, total DESC
                 LIMIT 10'
            )->fetchAll();
        } elseif ($role === 'SECRETARIO') {
            $secRow = null;
            if (!empty($user['secretaria_id'])) {
                $secRow = DB::query(
                    'SELECT name FROM secretarias WHERE id = :id LIMIT 1',
                    ['id' => (int)$user['secretaria_id']]
                )->fetch();
            }

            $secName = (string)($secRow['name'] ?? '');
            $secNameNorm = mb_strtolower($secName);

            $homeBreakdown['title'] = 'Por Unidade';
            if ($secNameNorm !== '') {
                if (str_contains($secNameNorm, 'educ')) {
                    $homeBreakdown['title'] = 'Por Escola';
                } elseif (str_contains($secNameNorm, 'saú') || str_contains($secNameNorm, 'sau')) {
                    $homeBreakdown['title'] = 'Por UBS';
                }
            }

            $homeBreakdownWhere = $whereConditions
                ? 'WHERE ' . implode(' AND ', $whereConditions) . ' AND d.unidade_id IS NOT NULL'
                : 'WHERE d.unidade_id IS NOT NULL';

            $homeBreakdown['rows'] = DB::query(
                'SELECT
                    d.unidade_id AS id,
                    COALESCE(un.name, "Sem unidade") AS label,
                    COUNT(*) AS total,
                    SUM(CASE WHEN d.status NOT IN ("RESOLVIDA", "CANCELADA") THEN 1 ELSE 0 END) AS pendentes,
                    SUM(CASE WHEN d.status NOT IN ("RESOLVIDA", "CANCELADA") AND d.sla_status = "ATRASADO" THEN 1 ELSE 0 END) AS atrasadas,
                    SUM(CASE WHEN d.status NOT IN ("RESOLVIDA", "CANCELADA") AND d.sla_status = "EM_RISCO" THEN 1 ELSE 0 END) AS em_risco,
                    SUM(CASE WHEN d.status = "ABERTA" THEN 1 ELSE 0 END) AS abertas
                 FROM demandas d
                 LEFT JOIN unidades un ON un.id = d.unidade_id
                 ' . $homeBreakdownWhere . '
                 GROUP BY d.unidade_id, label
                 ORDER BY pendentes DESC, atrasadas DESC, em_risco DESC, total DESC
                 LIMIT 10',
                $queryParams
            )->fetchAll();
        }

        //  POR SECRETARIA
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
                 WHERE (
                    d.opened_by_user_id = :uid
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
                )
                 GROUP BY sec.name
                 ORDER BY total DESC
                 LIMIT 10',
                [
                    'uid' => (int)$user['id'],
                    'watch_sid' => (int)$user['secretaria_id'],
                    'watch_sid2' => (int)$user['secretaria_id'],
                    'watch_sid3' => (int)$user['secretaria_id'],
                    'routed_sid' => (int)$user['secretaria_id'],
                ]
            )->fetchAll();

        } elseif (in_array($role, ['DIRETOR', 'SETOR'], true)) {

            //  CORRIGIDO (SEM PARAMETRO DUPLICADO)
            $bySecretaria = DB::query(
                'SELECT sec.name AS label, COUNT(*) AS total
                 FROM demandas d
                 LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
                 WHERE d.secretaria_id = :sid 
                    OR d.setor_id = :setor_id 
                    OR d.opened_by_user_id = :uid1 
                    OR d.assigned_user_id = :uid2
                 GROUP BY sec.name
                 ORDER BY total DESC
                 LIMIT 10',
                [
                    'sid' => (int)$user['secretaria_id'],
                    'setor_id' => (int)$user['setor_id'],
                    'uid1' => (int)$user['id'],
                    'uid2' => (int)$user['id']
                ]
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

        //  PRIORIDADE
        $byPriority = DB::query(
            "SELECT priority AS label, COUNT(*) AS total
             FROM demandas d
             $whereClause
             GROUP BY priority
             ORDER BY total DESC",
            $queryParams
        )->fetchAll();

        $recentDemandas = DB::query(
            "SELECT d.id, d.code, d.title, d.status, d.created_at
             FROM demandas d
             $whereClause
             ORDER BY d.created_at DESC
             LIMIT 4",
            $queryParams
        )->fetchAll();

        //  PERÍODO
        $months = [];
        $start = (new \DateTimeImmutable('first day of this month'))->modify('-5 months');

        for ($i = 0; $i < 6; $i++) {
            $months[] = $start->modify("+$i months")->format('Y-m');
        }

        $startDate = $start->format('Y-m-01 00:00:00');

        $secretariaMonthly = [
            'months' => $months,
            'series' => []
        ];

        //  EXECUTIVO (TOP SECRETARIAS)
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

            if ($topSecs) {

                $secIds = array_column($topSecs, 'sid');
                $placeholders = [];

                foreach ($secIds as $i => $id) {
                    $placeholders[] = ":sid$i";
                }

                $paramsIn = ['start' => $startDate];
                foreach ($secIds as $i => $id) {
                    $paramsIn["sid$i"] = $id;
                }

                $rows = DB::query(
                    'SELECT DATE_FORMAT(d.created_at, "%Y-%m") AS ym, d.secretaria_id AS sid, COUNT(*) AS total
                     FROM demandas d
                     WHERE d.created_at >= :start AND d.secretaria_id IN (' . implode(',', $placeholders) . ')
                     GROUP BY ym, sid
                     ORDER BY ym ASC',
                    $paramsIn
                )->fetchAll();

                $map = [];
                foreach ($rows as $r) {
                    $map[$r['sid']][$r['ym']] = $r['total'];
                }

                foreach ($topSecs as $sec) {
                    $data = [];
                    foreach ($months as $m) {
                        $data[] = $map[$sec['sid']][$m] ?? 0;
                    }

                    $secretariaMonthly['series'][] = [
                        'label' => $sec['name'],
                        'data' => $data
                    ];
                }
            }
        }

        //  RENDER
        $this->render('dashboard/index', [
            'stats' => $stats,
            'byStatus' => $byStatus,
            'bySecretaria' => $bySecretaria,
            'byPriority' => $byPriority,
            'secretariaMonthly' => $secretariaMonthly,
            'isExec' => $isExec,
            'homeBreakdown' => $homeBreakdown,
            'recentDemandas' => $recentDemandas,
        ]);
    }
}