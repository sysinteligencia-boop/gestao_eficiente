<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Core\Workflow;
use App\Models\Anexo;
use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Demanda;
use App\Models\Historico;
use App\Models\Secretaria;
use App\Models\Setor;
use App\Models\Subcategoria;
use App\Models\Unidade;
use App\Models\User;

/**
 * Controller principal para CRUD e fluxos de demandas (tickets).
 * Contém ações para listar, criar, editar, atribuir e alterar status.
 */
final class DemandsController extends Controller
{
    /** Verifica se o usuário pode editar a demanda */
    private function canEdit(array $user, array $demanda): bool
    {
        $role = (string)$user['role_key'];

        if (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            return true;
        }

        if ((int)($demanda['opened_by_user_id'] ?? 0) === (int)($user['id'] ?? 0)) {
            return true;
        }

        if ($role === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            $userSid = (int)$user['secretaria_id'];
            $currentSid = (int)($demanda['secretaria_id'] ?? 0);
            if ($currentSid === $userSid) {
                return true;
            }
            $handlingSid = Demanda::currentHandlingSecretariaId((int)$demanda['id'], $demanda['secretaria_id'] !== null ? (int)$demanda['secretaria_id'] : null);
            if ($handlingSid !== null && (int)$handlingSid === $userSid) {
                return true;
            }
            $originSid = Demanda::originSecretariaIdFromHistory((int)$demanda['id']);
            return $originSid !== null && (int)$originSid === $userSid;
        }

        return false;
    }

    /** Lista demandas com paginação e filtros. */
    public function index(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $page = (int)$request->input('page', 1);
        $perPage = (int)$request->input('per_page', 10);
        $page = max(1, $page);
        $perPage = max(1, min(200, $perPage));

        $filters = [
            'q' => (string)$request->input('q', ''),
            'status' => (string)$request->input('status', ''),
            'prioridade' => (string)$request->input('prioridade', ''),
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'unidade_id' => (string)$request->input('unidade_id', ''),
            'tecnico_id' => (string)$request->input('tecnico_id', ''),
            'sla_status' => (string)$request->input('sla_status', ''),
            'per_page' => (string)$perPage,
        ];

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

        $items = [];
        $total = 0;
        if ($role === 'SECRETARIO' && !empty($user['secretaria_id'])) {
            // Secretário vê demandas da própria secretaria E as que ele abriu
            $result = Demanda::paginateForSecretariaAndOwner((int)$user['secretaria_id'], (int)$user['id'], $filters, $page, $perPage);
            $items = $result['items'] ?? [];
            $total = (int)($result['total'] ?? 0);
        } else {
            $result = Demanda::paginate($filters, $page, $perPage);
            $items = $result['items'] ?? [];
            $total = (int)($result['total'] ?? 0);
        }

        $totalPages = (int)max(1, (int)ceil($total / max(1, $perPage)));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $this->render('demandas/index', [
            'items' => $items,
            'filters' => $filters,
            'pagination' => [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
            ],
            'statuses' => Workflow::statuses(),
            'priorities' => Demanda::priorities(),
            'secretarias' => Secretaria::listAll(),
        ]);
    }

    /** Exibe formulário de criação de demanda conforme privileges da role. */
    public function create(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $role = (string)$user['role_key'];
        $allSecretarias = Secretaria::listAll();
        $secretarias = $allSecretarias;

        if (in_array($role, ['TECNICO', 'DIRETOR'], true)) {
            $secretarias = array_values(array_filter($allSecretarias, fn (array $s): bool => (int)$s['id'] === (int)($user['secretaria_id'] ?? 0)));
            // Para Diretor: setor/unidade do usuário pré-selecionados e travados
            $setores = !empty($user['secretaria_id']) ? Setor::listBySecretaria((int)$user['secretaria_id']) : [];
            $unidades = !empty($user['setor_id']) ? Unidade::listBySetor((int)$user['setor_id']) : [];
            $this->render('demandas/create', [
                'secretarias' => $secretarias,
                'setores' => $setores,
                'unidades' => $unidades,
                'categorias' => Categoria::listAll(),
                'subcategorias' => [],
                'priorities' => Demanda::priorities(),
                'prefill' => $user,
                'role' => $role,
            ]);
            return;
        } elseif (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            // Podem abrir para qualquer secretaria e escolher setores/unidades
            $secretarias = $allSecretarias;
            // Setores/unidades via API
            $this->render('demandas/create', [
                'secretarias' => $secretarias,
                'setores' => [], // via API
                'unidades' => [], // via API
                'categorias' => Categoria::listAll(),
                'subcategorias' => [],
                'priorities' => Demanda::priorities(),
                'prefill' => $user,
                'role' => $role,
            ]);
            return;
        } elseif ($role === 'DIRETOR') {
            // Diretor só pode abrir para a própria secretaria
            $secretarias = array_values(array_filter($allSecretarias, fn (array $s): bool => (int)$s['id'] === (int)($user['secretaria_id'] ?? 0)));
            $setores = !empty($user['secretaria_id']) ? Setor::listBySecretaria((int)$user['secretaria_id']) : [];
            $unidades = !empty($user['setor_id']) ? Unidade::listBySetor((int)$user['setor_id']) : [];
            $this->render('demandas/create', [
                'secretarias' => $secretarias,
                'setores' => $setores,
                'unidades' => $unidades,
                'categorias' => Categoria::listAll(),
                'subcategorias' => [],
                'priorities' => Demanda::priorities(),
                'prefill' => $user,
                'role' => $role,
            ]);
            return;
        } elseif ($role === 'TECNICO') {
            // Técnico só pode abrir para a própria secretaria
            $secretarias = array_values(array_filter($allSecretarias, fn (array $s): bool => (int)$s['id'] === (int)($user['secretaria_id'] ?? 0)));
            $setores = !empty($user['secretaria_id']) ? Setor::listBySecretaria((int)$user['secretaria_id']) : [];
            $unidades = !empty($user['setor_id']) ? Unidade::listBySetor((int)$user['setor_id']) : [];
            $this->render('demandas/create', [
                'secretarias' => $secretarias,
                'setores' => $setores,
                'unidades' => $unidades,
                'categorias' => Categoria::listAll(),
                'subcategorias' => [],
                'priorities' => Demanda::priorities(),
                'prefill' => $user,
                'role' => $role,
            ]);
            return;
        } elseif ($role === 'SECRETARIO') {
            // Secretário pode criar para setor/unidade da própria secretaria, ou solicitar para outra secretaria (incluindo prefeito), ou para si mesmo
            $secretarias = array_values(array_filter($allSecretarias, fn (array $s): bool => (int)$s['id'] !== (int)($user['secretaria_id'] ?? 0)));
            $setores = !empty($user['secretaria_id']) ? Setor::listBySecretaria((int)$user['secretaria_id']) : [];
            $unidades = !empty($user['setor_id']) ? Unidade::listBySetor((int)$user['setor_id']) : [];
            $this->render('demandas/create', [
                'secretarias' => $secretarias,
                'setores' => $setores,
                'unidades' => $unidades,
                'categorias' => Categoria::listAll(),
                'subcategorias' => [],
                'priorities' => Demanda::priorities(),
                'prefill' => $user,
                'role' => $role,
            ]);
            return;
        }

        $this->render('demandas/create', [
            'secretarias' => $secretarias,
            'setores' => !empty($user['secretaria_id']) ? Setor::listBySecretaria((int)$user['secretaria_id']) : [],
            'unidades' => !empty($user['setor_id']) ? Unidade::listBySetor((int)$user['setor_id']) : [],
            'categorias' => Categoria::listAll(),
            'subcategorias' => [],
            'priorities' => Demanda::priorities(),
            'prefill' => $user,
            'role' => $role,
        ]);
    }

    /** Persiste nova demanda e processa uploads/ histórico. */
    public function store(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $role = (string)$user['role_key'];
        $title = trim((string)$request->input('title', ''));
        $description = trim((string)$request->input('description', ''));
        if ($title === '' || $description === '') {
            Flash::set('danger', 'Título e descrição são obrigatórios.');
            redirect('/demandas/nova');
        }

        $secretariaInput = (string)$request->input('secretaria_id', '');
        // Se não vier secretaria (ex: Secretário escolhendo setor da própria), usar a do usuário
        if ($secretariaInput === '' && !empty($user['secretaria_id'])) {
            $secretariaInput = (string)$user['secretaria_id'];
        }
        $data = [
            'opened_by_user_id' => (int)$user['id'],
            'secretaria_id' => $secretariaInput,
            'setor_id' => (string)$request->input('setor_id', (string)($user['setor_id'] ?? '')),
            'unidade_id' => (string)$request->input('unidade_id', (string)($user['unidade_id'] ?? '')),
            'categoria_id' => (string)$request->input('categoria_id', ''),
            'subcategoria_id' => (string)$request->input('subcategoria_id', ''),
            'title' => $title,
            'description' => $description,
            'priority' => (string)$request->input('priority', 'SEM'),
        ];

        if (in_array($role, ['DIRETOR', 'TECNICO'], true)) {
            $userSec = (int)($user['secretaria_id'] ?? 0);
            $selSec = $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : 0;
            if ($userSec === 0 || $selSec === 0 || $selSec !== $userSec) {
                Flash::set('danger', 'Você só pode solicitar demandas para a sua própria secretaria.');
                redirect('/demandas/nova');
            }
        } elseif (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            // Sem restrição: podem criar para qualquer secretaria
        } elseif ($role === 'SECRETARIO') {
            $userSec = (int)($user['secretaria_id'] ?? 0);
            $selSec = $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : 0;
            // Se selecionou uma secretaria, não pode ser a própria
            if ($selSec !== 0 && $selSec === $userSec) {
                Flash::set('danger', 'Secretário não pode solicitar demandas para a própria secretaria.');
                redirect('/demandas/nova');
            }
            // Se não escolheu secretaria, mas escolheu setor/unidade da própria, ok
            if ($selSec === 0 && (empty($data['setor_id']) && empty($data['unidade_id']))) {
                // Se não escolheu nada, assume que é para si mesmo (deixa secretaria vazia)
                $data['secretaria_id'] = '';
            } elseif ($selSec === 0 && (!empty($data['setor_id']) || !empty($data['unidade_id']))) {
                // Escolheu setor/unidade da própria: define secretaria como a do usuário
                $data['secretaria_id'] = (string)$userSec;
            }
        }

        $id = Demanda::create($data);
        Historico::add($id, (int)$user['id'], 'DEMANDA_CRIADA', [
            'title' => $title,
            'priority' => $data['priority'],
            'origin' => [
                'user_id' => (int)$user['id'],
                'secretaria_id' => $data['secretaria_id'] !== '' ? (int)$data['secretaria_id'] : null,
                'setor_id' => $data['setor_id'] !== '' ? (int)$data['setor_id'] : null,
                'unidade_id' => $data['unidade_id'] !== '' ? (int)$data['unidade_id'] : null,
            ],
        ]);

        if (isset($request->files['files']) && is_array($request->files['files'])) {
            $this->handleMultiUpload($id, (int)$user['id'], $request->files['files']);
        }

        Flash::set('success', 'Chamado criado.');
        redirect('/demandas/' . $id);
    }

    /** Trata upload múltiplo de anexos e registra histórico. */
    private function handleMultiUpload(int $demandaId, int $userId, array $files): void
    {
        if (!isset($files['name']) || !is_array($files['name'])) {
            return;
        }

        $count = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name' => $files['name'][$i] ?? null,
                'type' => $files['type'][$i] ?? null,
                'tmp_name' => $files['tmp_name'][$i] ?? null,
                'error' => $files['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                'size' => $files['size'][$i] ?? 0,
            ];

            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }

            $max = (int)config('security.uploads.max_bytes', 0);
            $size = (int)($file['size'] ?? 0);
            if ($max > 0 && $size > $max) {
                continue;
            }

            $tmp = (string)($file['tmp_name'] ?? '');
            if ($tmp === '' || !is_file($tmp)) {
                continue;
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string)$finfo->file($tmp);
            $allowed = (array)config('security.uploads.allowed_mime', []);
            if ($mime === '' || !in_array($mime, $allowed, true)) {
                continue;
            }

            $dir = (string)config('security.uploads.public_base_path');
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }

            $ext = pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION);
            $stored = bin2hex(random_bytes(16)) . ($ext ? '.' . $ext : '');
            $dest = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $stored;

            if (!move_uploaded_file($tmp, $dest)) {
                continue;
            }

            \App\Models\Anexo::create([
                'demanda_id' => $demandaId,
                'user_id' => $userId,
                'original_name' => (string)($file['name'] ?? 'arquivo'),
                'stored_name' => $stored,
                'mime_type' => $mime,
                'size_bytes' => $size,
            ]);

            \App\Models\Historico::add($demandaId, $userId, 'ANEXO', ['file' => $stored, 'mime' => $mime, 'size' => $size]);
        }
    }

    /** Exibe detalhes da demanda, comentários, anexos e histórico. */
    public function show(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        if (!$this->canView($user, $demanda)) {
            http_response_code(403);
            echo 'Acesso negado.';
            return;
        }

        $comments = Comentario::listByDemanda($id);
        $attachments = Anexo::listByDemanda($id);
        $history = Historico::listByDemanda($id);

        $techs = User::listAll();
        $secretarias = Secretaria::listAll();
        $setoresForDemandSecretaria = []; // roteamento padrão agora só por secretaria
        $handlingSecretariaId = Demanda::currentHandlingSecretariaId((int)$demanda['id'], $demanda['secretaria_id'] !== null ? (int)$demanda['secretaria_id'] : null);
        $techniciansBySecretaria = $handlingSecretariaId ? User::listTechniciansBySecretaria($handlingSecretariaId) : [];

        $this->render('demandas/show', [
            'demanda' => $demanda,
            'comments' => $comments,
            'attachments' => $attachments,
            'history' => $history,
            'statuses' => Workflow::statuses(),
            'priorities' => Demanda::priorities(),
            'resolutionTags' => [
                '' => '—',
                'RESOLVIDO' => 'Resolvido',
                'PARCIAL' => 'Parcial',
                'NAO_RESOLVIDO' => 'Não resolvido',
                'FALTA_MATERIAL' => 'Falta material',
                'EQUIPAMENTO_DANIFICADO' => 'Equipamento danificado',
            ],
            'technicians' => array_values(array_filter($techs, fn (array $u): bool => (string)$u['role_key'] === 'TECNICO')),
            'secretarias' => $secretarias,
            'setoresForDemandSecretaria' => $setoresForDemandSecretaria,
            'techniciansBySecretaria' => $techniciansBySecretaria,
            'handlingSecretariaId' => $handlingSecretariaId,
            'canOverride' => Workflow::canOverrideFlow(),
            'canEdit' => $this->canEdit($user, $demanda),
        ]);
    }

    /** Exibe formulário de edição se permissões permitirem. */
    public function edit(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }
        if (!$this->canView($user, $demanda) || !$this->canEdit($user, $demanda)) {
            http_response_code(403);
            echo 'Acesso negado.';
            return;
        }

        $this->render('demandas/edit', [
            'demanda' => $demanda,
        ]);
    }

    /** Atualiza título/descrição da demanda. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }
        if (!$this->canView($user, $demanda) || !$this->canEdit($user, $demanda)) {
            http_response_code(403);
            echo 'Acesso negado.';
            return;
        }

        $title = trim((string)$request->input('title', ''));
        $description = trim((string)$request->input('description', ''));
        if ($title === '' || $description === '') {
            Flash::set('danger', 'Título e descrição são obrigatórios.');
            redirect('/demandas/' . $id . '/editar');
        }

        Demanda::updateDetails($id, [
            'title' => $title,
            'description' => $description,
        ]);
        Historico::add($id, (int)$user['id'], 'EDITADO', ['fields' => ['title', 'description']]);
        Flash::set('success', 'Chamado atualizado.');
        redirect('/demandas/' . $id);
    }

    /** Verifica se o usuário tem permissão para visualizar a demanda. */
    private function canView(array $user, array $demanda): bool
    {
        $role = (string)$user['role_key'];
        // Criador sempre pode ver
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
            $handlingSid = Demanda::currentHandlingSecretariaId((int)$demanda['id'], $demanda['secretaria_id'] !== null ? (int)$demanda['secretaria_id'] : null);
            if ($handlingSid !== null && $handlingSid === $userSid) {
                return true;
            }
            $originSid = Demanda::originSecretariaIdFromHistory((int)$demanda['id']);
            return $originSid !== null && $originSid === $userSid;
        }
        if ($role === 'TECNICO') {
            return (int)$demanda['assigned_user_id'] === (int)$user['id'];
        }
        if (in_array($role, ['DIRETOR', 'SETOR'], true)) {
            // Se a demanda está na secretaria do diretor, ele pode ver
            if (!empty($user['secretaria_id']) && (int)($demanda['secretaria_id'] ?? 0) === (int)$user['secretaria_id']) {
                return true;
            }
            // Se a demanda está no setor do diretor, ele pode ver
            if (!empty($user['setor_id']) && !empty($demanda['setor_id'])) {
                return (int)$user['setor_id'] === (int)$demanda['setor_id'];
            }
            // Se a demanda foi atribuída ao diretor, ele pode ver
            if ((int)($demanda['assigned_user_id'] ?? 0) === (int)$user['id']) {
                return true;
            }
            return false;
        }
        return false;
    }

    /** Adiciona comentário à demanda e registra no histórico. */
    public function comment(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $id = (int)($params['id'] ?? 0);
        $demanda = Demanda::findById($id);
        if ($demanda === null || !$this->canView($user, $demanda)) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }
        if (in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        $msg = trim((string)$request->input('message', ''));
        if ($msg === '') {
            Flash::set('danger', 'Mensagem vazia.');
            redirect('/demandas/' . $id);
        }

        Comentario::create($id, (int)$user['id'], $msg);
        Historico::add($id, (int)$user['id'], 'COMENTARIO', ['message' => $msg]);

        Flash::set('success', 'Comentário enviado.');
        redirect('/demandas/' . $id);
    }

    /** Upload único de anexo para a demanda. */
    public function upload(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $id = (int)($params['id'] ?? 0);
        $demanda = Demanda::findById($id);
        if ($demanda === null || !$this->canView($user, $demanda)) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }
        if (in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        if (!isset($request->files['file']) || !is_array($request->files['file'])) {
            Flash::set('danger', 'Arquivo não enviado.');
            redirect('/demandas/' . $id);
        }

        $file = $request->files['file'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Flash::set('danger', 'Falha no upload.');
            redirect('/demandas/' . $id);
        }

        $max = (int)config('security.uploads.max_bytes', 0);
        $size = (int)($file['size'] ?? 0);
        if ($max > 0 && $size > $max) {
            Flash::set('danger', 'Arquivo excede o limite.');
            redirect('/demandas/' . $id);
        }

        $tmp = (string)($file['tmp_name'] ?? '');
        $mime = '';
        if (is_file($tmp)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string)$finfo->file($tmp);
        }

        $allowed = (array)config('security.uploads.allowed_mime', []);
        if ($mime === '' || !in_array($mime, $allowed, true)) {
            Flash::set('danger', 'Tipo de arquivo não permitido.');
            redirect('/demandas/' . $id);
        }

        $dir = (string)config('security.uploads.public_base_path');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $ext = pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION);
        $stored = bin2hex(random_bytes(16)) . ($ext ? '.' . $ext : '');
        $dest = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $stored;

        if (!move_uploaded_file($tmp, $dest)) {
            Flash::set('danger', 'Não foi possível salvar o arquivo.');
            redirect('/demandas/' . $id);
        }

        Anexo::create([
            'demanda_id' => $id,
            'user_id' => (int)$user['id'],
            'original_name' => (string)($file['name'] ?? 'arquivo'),
            'stored_name' => $stored,
            'mime_type' => $mime,
            'size_bytes' => $size,
        ]);

        Historico::add($id, (int)$user['id'], 'ANEXO', ['file' => $stored, 'mime' => $mime, 'size' => $size]);

        Flash::set('success', 'Anexo enviado.');
        redirect('/demandas/' . $id);
    }

    /** Define prioridade da demanda. */
    public function setPriority(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $priority = (string)$request->input('priority', 'SEM');

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = Demanda::findById($id);
        if ($demanda && in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        Demanda::setPriority($id, $priority);
        Historico::add($id, (int)$user['id'], 'PRIORIDADE', ['priority' => $priority]);

        Flash::set('success', 'Prioridade atualizada.');
        redirect('/demandas/' . $id);
    }

    /** Registra despacho da secretaria e atualiza status. */
    public function dispatchSecretaria(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $text = trim((string)$request->input('text', ''));

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = Demanda::findById($id);
        if ($demanda && in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        if ($text === '') {
            Flash::set('danger', 'Despacho é obrigatório.');
            redirect('/demandas/' . $id);
        }

        Demanda::dispatchSecretaria($id, (int)$user['id'], $text);
        Demanda::changeStatus($id, Workflow::STATUS_EM_ANALISE, null);
        Historico::add($id, (int)$user['id'], 'DESPACHO_SECRETARIA', ['text' => $text]);

        Flash::set('success', 'Despacho registrado.');
        redirect('/demandas/' . $id);
    }

    /** Atribui (ou remove atribuição) de técnico para a demanda. */
    public function assign(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $technician = (string)$request->input('assigned_user_id', '');

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }
        if (in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        if (empty($demanda['secretaria_dispatch_at']) && !Workflow::canOverrideFlow()) {
            Flash::set('danger', 'A demanda não pode ser encaminhada sem despacho da secretaria.');
            redirect('/demandas/' . $id);
        }

        $handlingSecretariaId = Demanda::currentHandlingSecretariaId((int)$demanda['id'], $demanda['secretaria_id'] !== null ? (int)$demanda['secretaria_id'] : null);
        if ((string)$user['role_key'] === 'SECRETARIO' && !Workflow::canOverrideFlow()) {
            $userSid = (int)($user['secretaria_id'] ?? 0);
            if ($handlingSecretariaId === null || $userSid !== (int)$handlingSecretariaId) {
                Flash::set('danger', 'Somente a secretaria responsável atual pode atribuir o técnico.');
                redirect('/demandas/' . $id);
            }
        }
        if ((string)$user['role_key'] === 'DIRETOR' && !Workflow::canOverrideFlow()) {
            $userSid = (int)($user['secretaria_id'] ?? 0);
            if ($handlingSecretariaId === null || $userSid !== (int)$handlingSecretariaId) {
                Flash::set('danger', 'Diretor só pode resolver demandas da sua secretaria. Não pode encaminhar para outra secretaria.');
                redirect('/demandas/' . $id);
            }
        }

        $techId = $technician !== '' ? (int)$technician : null;
        if ($techId !== null) {
            $secretariaId = $handlingSecretariaId !== null ? (int)$handlingSecretariaId : 0;
            if ($secretariaId <= 0) {
                Flash::set('danger', 'Roteie a demanda para uma secretaria antes de atribuir técnico.');
                redirect('/demandas/' . $id);
            }
            $allowed = User::listTechniciansBySecretaria($secretariaId);
            $ids = array_map(fn ($u) => (int)$u['id'], $allowed);
            if (!in_array($techId, $ids, true)) {
                Flash::set('danger', 'Atribuição inválida: o técnico precisa pertencer à secretaria responsável.');
                redirect('/demandas/' . $id);
            }
        } else {
            if ($handlingSecretariaId !== null && User::countTechniciansBySecretaria((int)$handlingSecretariaId) === 0) {
                Demanda::assignTechnician($id, null);
                Demanda::changeStatus($id, Workflow::STATUS_ENCAMINHADA, null);
                Historico::add($id, (int)$user['id'], 'ATRIBUICAO_TECNICO', ['assigned_user_id' => null, 'info' => 'Secretaria sem técnicos. Encaminhado sem atribuição.']);
                Flash::set('success', 'Secretaria sem técnicos. Encaminhe para outra secretaria.');
                redirect('/demandas/' . $id);
            }
        }
        Demanda::assignTechnician($id, $techId);
        Demanda::changeStatus($id, Workflow::STATUS_ENCAMINHADA, null);
        Historico::add($id, (int)$user['id'], 'ATRIBUICAO_TECNICO', ['assigned_user_id' => $techId]);

        Flash::set('success', 'Técnico atribuído.');
        redirect('/demandas/' . $id);
    }

    /** Roteia demanda para outra secretaria (mantendo origem). */
    public function route(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }
        if (in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        $targetSecretaria = (string)$request->input('secretaria_id', '');
        $targetSetor = '';
        if ($targetSecretaria === '') {
            Flash::set('danger', 'Selecione a secretaria responsável.');
            redirect('/demandas/' . $id);
        }

        if ((string)$user['role_key'] === 'SECRETARIO') {
            $userSec = (int)($user['secretaria_id'] ?? 0);
            $originSec = (int)($demanda['secretaria_id'] ?? 0);
            if ($userSec !== 0 && $originSec !== 0 && $userSec !== $originSec && !Workflow::canOverrideFlow()) {
                Flash::set('danger', 'Somente o secretário da secretaria de origem pode encaminhar a demanda.');
                redirect('/demandas/' . $id);
            }
        }

        $sid = (int)$targetSecretaria;
        $stid = null;

        \App\Core\DB::query(
            'UPDATE demandas
             SET assigned_user_id = NULL,
                 updated_at = NOW()
             WHERE id = :id',
            ['id' => $id]
        );

        Historico::add($id, (int)$user['id'], 'ROTEAMENTO', ['to_secretaria_id' => $sid]);
        Demanda::changeStatus($id, Workflow::STATUS_ENCAMINHADA, null);
        Flash::set('success', 'Fluxo encaminhado para a secretaria responsável (mantendo a secretaria de origem).');
        redirect('/demandas/' . $id);
    }

    /** Atualiza a data/hora de SLA da demanda. */
    public function updateSla(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }

        if (in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar SLA.');
                redirect('/demandas/' . $id);
            }
        }

        $raw = trim((string)$request->input('sla_due_at', ''));
        $due = null;
        if ($raw !== '') {
            $raw = str_replace('T', ' ', $raw);
            if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}$/', $raw)) {
                $due = $raw . ':00';
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $raw)) {
                $due = $raw;
            } else {
                Flash::set('danger', 'Data de SLA inválida.');
                redirect('/demandas/' . $id);
            }
        }

        Demanda::updateSlaDueAt($id, $due);
        Historico::add($id, (int)$user['id'], 'SLA_ALTERADO', ['sla_due_at' => $due]);
        Flash::set('success', 'SLA atualizado.');
        redirect('/demandas/' . $id);
    }

    /** Altera status da demanda e registra resolução/ histórico. */
    public function changeStatus(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $status = (string)$request->input('status', '');
        $resolutionTag = (string)$request->input('resolution_tag', '');
        $resolutionCustom = trim((string)$request->input('resolution_custom', ''));

        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $demanda = Demanda::findById($id);
        if ($demanda === null) {
            http_response_code(404);
            echo 'Chamado não encontrado.';
            return;
        }
        if (in_array((string)$demanda['status'], [\App\Core\Workflow::STATUS_RESOLVIDA, \App\Core\Workflow::STATUS_CANCELADA], true)) {
            if ((string)$user['role_key'] !== 'ADMINISTRADOR') {
                Flash::set('danger', 'Chamado concluído. Apenas o administrador pode alterar.');
                redirect('/demandas/' . $id);
            }
        }

        $allowed = $this->allowedStatusesForUser($user);
        if (!Workflow::canOverrideFlow() && !in_array($status, $allowed, true)) {
            Flash::set('danger', 'Status não permitido para seu perfil.');
            redirect('/demandas/' . $id);
        }

        if (in_array($status, [Workflow::STATUS_ENCAMINHADA, Workflow::STATUS_EM_EXECUCAO, Workflow::STATUS_AGUARDANDO_MATERIAL, Workflow::STATUS_PARCIALMENTE_RESOLVIDA, Workflow::STATUS_RESOLVIDA], true)) {
            if (empty($demanda['secretaria_dispatch_at']) && !Workflow::canOverrideFlow()) {
                Flash::set('danger', 'A demanda não pode sair do fluxo da secretaria sem despacho.');
                redirect('/demandas/' . $id);
            }
        }

        if ((string)$user['role_key'] === 'TECNICO' && (int)$demanda['assigned_user_id'] !== (int)$user['id'] && !Workflow::canOverrideFlow()) {
            Flash::set('danger', 'Você só pode atualizar chamados atribuídos a você.');
            redirect('/demandas/' . $id);
        }

        $finalTag = $resolutionTag !== '' ? $resolutionTag : null;
        if ($resolutionCustom !== '' && in_array((string)$user['role_key'], ['TECNICO', 'SECRETARIO', 'ADMINISTRADOR'], true)) {
            $finalTag = trim(($finalTag ?? '') . ' | ' . $resolutionCustom, ' |');
        }

        Demanda::changeStatus($id, $status, $finalTag);
        Historico::add($id, (int)$user['id'], 'STATUS', ['from' => (string)$demanda['status'], 'to' => $status, 'resolution_tag' => $finalTag]);

        Flash::set('success', 'Status atualizado.');
        redirect('/demandas/' . $id);
    }

    /** Retorna lista de status que o usuário pode aplicar (pelo papel). */
    private function allowedStatusesForUser(array $user): array
    {
        $role = (string)$user['role_key'];
        if (in_array($role, ['ADMINISTRADOR', 'PREFEITO', 'GESTOR'], true)) {
            return array_keys(Workflow::statuses());
        }
        if ($role === 'SECRETARIO') {
            return [
                Workflow::STATUS_RECEBIDA_SECRETARIA,
                Workflow::STATUS_EM_ANALISE,
                Workflow::STATUS_ENCAMINHADA,
                Workflow::STATUS_EM_EXECUCAO,
                Workflow::STATUS_AGUARDANDO_MATERIAL,
                Workflow::STATUS_PARCIALMENTE_RESOLVIDA,
                Workflow::STATUS_RESOLVIDA,
                Workflow::STATUS_CANCELADA,
            ];
        }
        if ($role === 'TECNICO') {
            return [
                Workflow::STATUS_EM_EXECUCAO,
                Workflow::STATUS_AGUARDANDO_MATERIAL,
                Workflow::STATUS_PARCIALMENTE_RESOLVIDA,
                Workflow::STATUS_RESOLVIDA,
            ];
        }
        return [Workflow::STATUS_CANCELADA];
    }
}
