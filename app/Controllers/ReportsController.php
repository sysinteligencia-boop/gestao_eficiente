<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\PdfLite;
use App\Core\Request;

/**
 * Controller responsável por relatórios exportáveis (CSV, XLS, PDF, HTML).
 */
final class ReportsController extends Controller
{
    /**
     * Gera relatório de demandas com suporte a filtros e formatos (html,csv,xls,pdf).
     *
     * @param Request $request
     * @param array $params
     * @return void
     */
    public function demands(Request $request, array $params = []): void
    {
        $format = strtolower((string)$request->input('format', 'html'));

        $filters = [
            'q' => (string)$request->input('q', ''),
            'status' => (string)$request->input('status', ''),
            'prioridade' => (string)$request->input('prioridade', ''),
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'tecnico_id' => (string)$request->input('tecnico_id', ''),
            'sla_status' => (string)$request->input('sla_status', ''),
            'from' => (string)$request->input('from', ''),
            'to' => (string)$request->input('to', ''),
        ];

        $data = $this->queryDemands($filters);

        if (in_array($format, ['csv', 'xls'], true)) {
            $filename = 'relatorio-demandas-' . date('Ymd-His') . ($format === 'xls' ? '.xls' : '.csv');
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo $this->toCsv($data);
            return;
        }

        if ($format === 'pdf') {
            $lines = [];
            foreach ($data as $d) {
                $lines[] = $d['code'] . ' | ' . $d['status'] . ' | ' . $d['priority'] . ' | ' . $d['secretaria_name'] . ' | ' . $d['title'];
            }
            $pdf = PdfLite::makeSimpleReport('Relatório de Demandas', $lines);
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="relatorio-demandas-' . date('Ymd-His') . '.pdf"');
            echo $pdf;
            return;
        }

        $this->render('reports/demandas', [
            'items' => $data,
            'filters' => $filters,
        ]);
    }

    /**
     * Consulta as demandas aplicando filtros fornecidos pelo usuário.
     * Retorna um array com até 5000 registros.
     *
     * @param array $filters
     * @return array
     */
    private function queryDemands(array $filters): array
    {
        $where = [];
        $params = [];

        $user = Auth::user();
        if ($user && (string)$user['role_key'] === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            $where[] = '(
                d.secretaria_id = :watch_sid_current
                OR EXISTS (
                    SELECT 1
                    FROM historico h
                    WHERE h.demanda_id = d.id
                      AND h.action = "DEMANDA_CRIADA"
                      AND CAST(JSON_UNQUOTE(JSON_EXTRACT(h.meta_json, "$.origin.secretaria_id")) AS UNSIGNED) = :watch_sid_origin
                )
            )';
            $params['watch_sid_current'] = (int)$user['secretaria_id'];
            $params['watch_sid_origin'] = (int)$user['secretaria_id'];
        }

        if ($filters['q'] !== '') {
            $where[] = '(d.title LIKE :q OR d.description LIKE :q OR d.code LIKE :q)';
            $params['q'] = '%' . trim($filters['q']) . '%';
        }
        if ($filters['status'] !== '') {
            $where[] = 'd.status = :status';
            $params['status'] = $filters['status'];
        }
        if ($filters['prioridade'] !== '') {
            $where[] = 'd.priority = :priority';
            $params['priority'] = $filters['prioridade'];
        }
        if ($filters['secretaria_id'] !== '') {
            $where[] = 'd.secretaria_id = :secretaria_id';
            $params['secretaria_id'] = (int)$filters['secretaria_id'];
        }
        if ($filters['tecnico_id'] !== '') {
            $where[] = 'd.assigned_user_id = :assigned_user_id';
            $params['assigned_user_id'] = (int)$filters['tecnico_id'];
        }
        if ($filters['sla_status'] !== '') {
            $where[] = 'd.sla_status = :sla_status';
            $params['sla_status'] = $filters['sla_status'];
        }
        if ($filters['from'] !== '') {
            $where[] = 'd.created_at >= :from';
            $params['from'] = $filters['from'] . ' 00:00:00';
        }
        if ($filters['to'] !== '') {
            $where[] = 'd.created_at <= :to';
            $params['to'] = $filters['to'] . ' 23:59:59';
        }

        $sql = '
            SELECT d.code, d.title, d.status, d.priority, d.sla_status, d.created_at,
                   COALESCE(sec.name, "Sem secretaria") AS secretaria_name,
                   COALESCE(tech.name, "") AS technician_name
            FROM demandas d
            LEFT JOIN secretarias sec ON sec.id = d.secretaria_id
            LEFT JOIN users tech ON tech.id = d.assigned_user_id
        ';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY d.created_at DESC LIMIT 5000';

        return DB::query($sql, $params)->fetchAll();
    }

    /**
     * Converte resultado para CSV (UTF-8 BOM) usado em downloads.
     *
     * @param array $data
     * @return string
     */
    private function toCsv(array $data): string
    {
        $out = "\xEF\xBB\xBF";
        $fh = fopen('php://temp', 'r+');
        fputcsv($fh, ['Código', 'Título', 'Status', 'Prioridade', 'SLA', 'Secretaria', 'Técnico', 'Criado em'], ';');
        foreach ($data as $d) {
            fputcsv(
                $fh,
                [
                    $d['code'],
                    $d['title'],
                    $d['status'],
                    $d['priority'],
                    $d['sla_status'],
                    $d['secretaria_name'],
                    $d['technician_name'],
                    $d['created_at'],
                ],
                ';'
            );
        }
        rewind($fh);
        $out .= stream_get_contents($fh);
        fclose($fh);
        return $out;
    }
}
