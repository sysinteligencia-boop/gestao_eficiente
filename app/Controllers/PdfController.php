<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;

/**
 * Controller para geração de PDFs (demandas, relatórios e andamentos).
 */
final class PdfController extends Controller
{
    /** Gera PDF da demanda especificada (visualização inline). */
    public function demanda(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = \App\Models\Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Demanda não encontrada.';
            return;
        }

        if (!$this->canView($user, $demanda)) {
            http_response_code(403);
            echo 'Acesso negado.';
            return;
        }

        $this->generateDemandaPdf($demanda, $user);
    }

    /** Gera PDF contendo um relatório de demandas conforme filtros. */
    public function relatorioPdf(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $filters = [
            'q' => (string)$request->input('q', ''),
            'status' => (string)$request->input('status', ''),
            'prioridade' => (string)$request->input('prioridade', ''),
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'tecnico_id' => (string)$request->input('tecnico_id', ''),
            'sla_status' => (string)$request->input('sla_status', ''),
        ];

        // Aplicar as mesmas regras de filtro do DemandsController@index
        $role = (string)$user['role_key'];
        if (!in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            if ($role === 'SECRETARIO' && !empty($user['secretaria_id'])) {
                $filters['watch_secretaria_id'] = (int)$user['secretaria_id'];
            } elseif ($role === 'TECNICO') {
                $filters['tecnico_id'] = (string)$user['id'];
            } else {
                $filters['opened_by_user_id'] = (int)$user['id'];
            }
        }

        if ($role === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            $items = \App\Models\Demanda::listForSecretariaAndOwner((int)$user['secretaria_id'], (int)$user['id'], $filters);
        } else {
            $items = \App\Models\Demanda::list($filters);
        }

        $this->generateRelatorioPdf($items, $filters, $user);
    }

    /** Gera PDF de andamento (histórico) de uma demanda. */
    public function andamento(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = \App\Models\Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Demanda não encontrada.';
            return;
        }

        if (!$this->canView($user, $demanda)) {
            http_response_code(403);
            echo 'Acesso negado.';
            return;
        }

        $this->generateAndamentoPdf($demanda, $user);
    }

    private function canView(array $user, array $demanda): bool
    {
        // Reutiliza a mesma lógica do DemandsController
        $role = (string)$user['role_key'];
        if ((int)$demanda['opened_by_user_id'] === (int)$user['id']) {
            return true;
        }
        if (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            return true;
        }
        if ($role === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            $userSid = (int)$user['secretaria_id'];
            if ($userSid === (int)($demanda['secretaria_id'] ?? 0)) {
                return true;
            }
            $handlingSid = \App\Models\Demanda::currentHandlingSecretariaId((int)$demanda['id'], $demanda['secretaria_id'] !== null ? (int)$demanda['secretaria_id'] : null);
            if ($handlingSid !== null && $handlingSid === $userSid) {
                return true;
            }
            $originSid = \App\Models\Demanda::originSecretariaIdFromHistory((int)$demanda['id']);
            return $originSid !== null && $originSid === $userSid;
        }
        if ($role === 'TECNICO') {
            return (int)$demanda['assigned_user_id'] === (int)$user['id'];
        }
        if (in_array($role, ['DIRETOR', 'SETOR'], true)) {
            if (!empty($user['secretaria_id']) && (int)($demanda['secretaria_id'] ?? 0) === (int)$user['secretaria_id']) {
                return true;
            }
            if (!empty($user['setor_id']) && !empty($demanda['setor_id'])) {
                return (int)$user['setor_id'] === (int)$demanda['setor_id'];
            }
            if ((int)($demanda['assigned_user_id'] ?? 0) === (int)$user['id']) {
                return true;
            }
            return false;
        }
        return false;
    }

    private function generateDemandaPdf(array $demanda, array $user): void
    {
        // Se mPDF estiver disponível, use-o; senão, use PdfLite simples
        if (class_exists('\Mpdf\Mpdf')) {
            $this->generateDemandaPdfMpdf($demanda, $user);
        } else {
            $this->generateDemandaPdfLite($demanda, $user);
        }
    }

    private function generateDemandaPdfMpdf(array $demanda, array $user): void
    {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'pt',
            'format' => 'A4',
            'default_font_size' => 10,
            'default_font' => 'Arial',
            'margin_top' => 60,
            'margin_bottom' => 40,
            'margin_left' => 20,
            'margin_right' => 20,
        ]);

        // Timbrado (cabeçalho)
        $header = '<div style="text-align: center; border-bottom: 1px solid #000; padding-bottom: 5px;">
            <h1 style="margin: 0;">PREFEITURA MUNICIPAL</h1>
            <p style="margin: 0;">Secretaria: ' . e($demanda['secretaria_name'] ?? '—') . '</p>
        </div>';
        $mpdf->SetHTMLHeader($header);

        // Rodapé
        $footer = '<div style="text-align: center; border-top: 1px solid #000; padding-top: 5px; font-size: 9px;">
            Página {PAGENO} de {nbpg}
        </div>';
        $mpdf->SetHTMLFooter($footer);

        // Corpo do PDF
        $html = '<h2>Demanda #' . e($demanda['code']) . '</h2>';
        $html .= '<p><strong>Data de abertura:</strong> ' . date('d/m/Y H:i', strtotime($demanda['created_at'])) . '</p>';
        $html .= '<p><strong>Solicitante:</strong> ' . e($demanda['opened_by_name'] ?? '—') . '</p>';
        $html .= '<p><strong>Secretaria:</strong> ' . e($demanda['secretaria_name'] ?? '—') . '</p>';
        $html .= '<p><strong>Setor:</strong> ' . e($demanda['setor_name'] ?? '—') . '</p>';
        $html .= '<p><strong>Unidade:</strong> ' . e($demanda['unidade_name'] ?? '—') . '</p>';
        $html .= '<p><strong>Categoria:</strong> ' . e($demanda['categoria_name'] ?? '—') . '</p>';
        $html .= '<p><strong>Subcategoria:</strong> ' . e($demanda['subcategoria_name'] ?? '—') . '</p>';
        $html .= '<p><strong>Prioridade:</strong> ' . e($demanda['priority']) . '</p>';
        $html .= '<p><strong>Status:</strong> ' . e($demanda['status']) . '</p>';
        $html .= '<h3>Descrição</h3>';
        $html .= '<p>' . nl2br(e($demanda['description'])) . '</p>';

        $mpdf->WriteHTML($html);

        // Saída
        $filename = 'demanda_' . $demanda['code'] . '.pdf';
        $mpdf->Output($filename, 'I'); // I = inline (abre no navegador)
    }

    private function generateDemandaPdfLite(array $demanda, array $user): void
    {
        $lines = [
            'Código: ' . $demanda['code'],
            'Data de abertura: ' . date('d/m/Y H:i', strtotime($demanda['created_at'])),
            'Solicitante: ' . ($demanda['opened_by_name'] ?? '—'),
            'Secretaria: ' . ($demanda['secretaria_name'] ?? '—'),
            'Setor: ' . ($demanda['setor_name'] ?? '—'),
            'Unidade: ' . ($demanda['unidade_name'] ?? '—'),
            'Categoria: ' . ($demanda['categoria_name'] ?? '—'),
            'Subcategoria: ' . ($demanda['subcategoria_name'] ?? '—'),
            'Prioridade: ' . $demanda['priority'],
            'Status: ' . $demanda['status'],
            '',
            'Descrição:',
            wordwrap($demanda['description'], 80),
        ];

        $pdf = \App\Core\PdfLite::makeSimpleReport('Demanda #' . $demanda['code'], $lines);
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="demanda_' . $demanda['code'] . '.pdf"');
        echo $pdf;
    }

    private function generateRelatorioPdf(array $items, array $filters, array $user): void
    {
        if (class_exists('\Mpdf\Mpdf')) {
            $this->generateRelatorioPdfMpdf($items, $filters, $user);
        } else {
            $this->generateRelatorioPdfLite($items, $filters, $user);
        }
    }

    private function generateRelatorioPdfMpdf(array $items, array $filters, array $user): void
    {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'pt',
            'format' => 'A4',
            'default_font_size' => 10,
            'default_font' => 'Arial',
            'orientation' => 'L',
            'margin_top' => 60,
            'margin_bottom' => 40,
            'margin_left' => 15,
            'margin_right' => 15,
        ]);

        // Timbrado
        $header = '<div style="text-align: center; border-bottom: 1px solid #000; padding-bottom: 5px;">
            <h1 style="margin: 0;">PREFEITURA MUNICIPAL</h1>
            <p style="margin: 0;">Relatório de Demandas</p>
        </div>';
        $mpdf->SetHTMLHeader($header);

        $footer = '<div style="text-align: center; border-top: 1px solid #000; padding-top: 5px; font-size: 9px;">
            Página {PAGENO} de {nbpg}
        </div>';
        $mpdf->SetHTMLFooter($footer);

        $html = '<h2>Relatório de Demandas</h2>';
        $html .= '<p><strong>Filtros aplicados:</strong> ';
        $filtrosAplicados = [];
        if (!empty($filters['q'])) $filtrosAplicados[] = 'Busca: ' . e($filters['q']);
        if (!empty($filters['status'])) $filtrosAplicados[] = 'Status: ' . e($filters['status']);
        if (!empty($filters['prioridade'])) $filtrosAplicados[] = 'Prioridade: ' . e($filters['prioridade']);
        if (!empty($filters['secretaria_id'])) $filtrosAplicados[] = 'Secretaria: ' . e($filters['secretaria_id']);
        if (!empty($filters['tecnico_id'])) $filtrosAplicados[] = 'Técnico: ' . e($filters['tecnico_id']);
        if (!empty($filters['sla_status'])) $filtrosAplicados[] = 'SLA: ' . e($filters['sla_status']);
        $html .= implode('; ', $filtrosAplicados) ?: 'Nenhum';
        $html .= '</p>';

        $html .= '<table border="1" cellpadding="4" cellspacing="0" width="100%">';
        $html .= '<tr><th>Código</th><th>Título</th><th>Solicitante</th><th>Secretaria</th><th>Status</th><th>Prioridade</th><th>Data Abertura</th></tr>';
        foreach ($items as $item) {
            $html .= '<tr>';
            $html .= '<td>' . e($item['code']) . '</td>';
            $html .= '<td>' . e($item['title']) . '</td>';
            $html .= '<td>' . e($item['opened_by_name']) . '</td>';
            $html .= '<td>' . e($item['secretaria_name'] ?? '—') . '</td>';
            $html .= '<td>' . e($item['status']) . '</td>';
            $html .= '<td>' . e($item['priority']) . '</td>';
            $html .= '<td>' . date('d/m/Y H:i', strtotime($item['created_at'])) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';
        $html .= '<p><strong>Total:</strong> ' . count($items) . ' demandas</p>';

        $mpdf->WriteHTML($html);

        $filename = 'relatorio_demandas_' . date('YmdHis') . '.pdf';
        $mpdf->Output($filename, 'I');
    }

    private function generateRelatorioPdfLite(array $items, array $filters, array $user): void
    {
        $lines = ['Relatório de Demandas', ''];
        $lines[] = 'Filtros aplicados: ';
        if (!empty($filters['q'])) $lines[] = 'Busca: ' . $filters['q'];
        if (!empty($filters['status'])) $lines[] = 'Status: ' . $filters['status'];
        if (!empty($filters['prioridade'])) $lines[] = 'Prioridade: ' . $filters['prioridade'];
        if (!empty($filters['secretaria_id'])) $lines[] = 'Secretaria: ' . $filters['secretaria_id'];
        if (!empty($filters['tecnico_id'])) $lines[] = 'Técnico: ' . $filters['tecnico_id'];
        if (!empty($filters['sla_status'])) $lines[] = 'SLA: ' . $filters['sla_status'];
        $lines[] = '';
        $lines[] = 'Código | Título | Solicitante | Secretaria | Status | Prioridade | Data';
        foreach ($items as $item) {
            $linha = sprintf(
                '%s | %s | %s | %s | %s | %s | %s',
                $item['code'],
                mb_substr($item['title'], 0, 30),
                $item['opened_by_name'],
                $item['secretaria_name'] ?? '—',
                $item['status'],
                $item['priority'],
                date('d/m/Y H:i', strtotime($item['created_at']))
            );
            $lines[] = $linha;
        }
        $lines[] = '';
        $lines[] = 'Total: ' . count($items) . ' demandas';

        $pdf = \App\Core\PdfLite::makeSimpleReport('Relatório de Demandas', $lines);
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="relatorio_demandas_' . date('YmdHis') . '.pdf"');
        echo $pdf;
    }

    private function generateAndamentoPdf(array $demanda, array $user): void
    {
        if (class_exists('\Mpdf\Mpdf')) {
            $this->generateAndamentoPdfMpdf($demanda, $user);
        } else {
            $this->generateAndamentoPdfLite($demanda, $user);
        }
    }

    private function generateAndamentoPdfMpdf(array $demanda, array $user): void
    {
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'pt',
            'format' => 'A4',
            'default_font_size' => 10,
            'default_font' => 'Arial',
            'margin_top' => 60,
            'margin_bottom' => 40,
            'margin_left' => 20,
            'margin_right' => 20,
        ]);

        // Timbrado
        $header = '<div style="text-align: center; border-bottom: 1px solid #000; padding-bottom: 5px;">
            <h1 style="margin: 0;">PREFEITURA MUNICIPAL</h1>
            <p style="margin: 0;">Relatório de Andamento - Demanda #' . e($demanda['code']) . '</p>
        </div>';
        $mpdf->SetHTMLHeader($header);

        $footer = '<div style="text-align: center; border-top: 1px solid #000; padding-top: 5px; font-size: 9px;">
            Página {PAGENO} de {nbpg}
        </div>';
        $mpdf->SetHTMLFooter($footer);

        $html = '<h2>Demanda #' . e($demanda['code']) . '</h2>';
        $html .= '<p><strong>Título:</strong> ' . e($demanda['title']) . '</p>';
        $html .= '<p><strong>Descrição:</strong> ' . nl2br(e($demanda['description'])) . '</p>';
        $html .= '<h3>Checklist de Andamento</h3>';

        // Buscar histórico
        $historico = \App\Models\Historico::listByDemanda((int)$demanda['id']);
        $statuses = \App\Core\Workflow::statuses();

        $html .= '<table border="1" cellpadding="4" cellspacing="0" width="100%">';
        $html .= '<tr><th>Data/Hora</th><th>Ação</th><th>Usuário</th><th>Observações</th></tr>';
        foreach ($historico as $h) {
            $action = $h['action'];
            $label = $statuses[$action] ?? $action;
            $obs = '';
            if (!empty($h['meta_json'])) {
                $meta = json_decode($h['meta_json'], true);
                if (isset($meta['info'])) $obs = e($meta['info']);
                if (isset($meta['assigned_user_id'])) {
                    $tech = \App\Models\User::findById((int)$meta['assigned_user_id']);
                    $obs .= ' Técnico: ' . e($tech['name'] ?? '');
                }
            }
            $html .= '<tr>';
            $html .= '<td>' . date('d/m/Y H:i', strtotime($h['created_at'])) . '</td>';
            $html .= '<td>' . e($label) . '</td>';
            $html .= '<td>' . e($h['user_name'] ?? '') . '</td>';
            $html .= '<td>' . $obs . '</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';

        $mpdf->WriteHTML($html);

        $filename = 'andamento_' . $demanda['code'] . '.pdf';
        $mpdf->Output($filename, 'I');
    }

    private function generateAndamentoPdfLite(array $demanda, array $user): void
    {
        $lines = [
            'Relatório de Andamento - Demanda #' . $demanda['code'],
            'Título: ' . $demanda['title'],
            'Descrição: ' . wordwrap($demanda['description'], 80),
            '',
            'Histórico:',
        ];
        $historico = \App\Models\Historico::listByDemanda((int)$demanda['id']);
        $statuses = \App\Core\Workflow::statuses();
        foreach ($historico as $h) {
            $action = $h['action'];
            $label = $statuses[$action] ?? $action;
            $obs = '';
            if (!empty($h['meta_json'])) {
                $meta = json_decode($h['meta_json'], true);
                if (isset($meta['info'])) $obs = ' - ' . e($meta['info']);
                if (isset($meta['assigned_user_id'])) {
                    $tech = \App\Models\User::findById((int)$meta['assigned_user_id']);
                    $obs .= ' - Técnico: ' . e($tech['name'] ?? '');
                }
            }
            $lines[] = date('d/m/Y H:i', strtotime($h['created_at'])) . ' - ' . $label . ' - ' . e($h['user_name'] ?? '') . $obs;
        }

        $pdf = \App\Core\PdfLite::makeSimpleReport('Andamento - Demanda #' . $demanda['code'], $lines);
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="andamento_' . $demanda['code'] . '.pdf"');
        echo $pdf;
    }
}
