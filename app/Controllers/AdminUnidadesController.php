<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Secretaria;
use App\Models\Setor;
use App\Models\Unidade;

/** Controller para CRUD de Unidades. */
final class AdminUnidadesController extends Controller
{
    /** Lista unidades com secretarias e setores para filtro. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/unidades/index', [
            'items' => Unidade::listAll(),
            'secretarias' => Secretaria::listAll(),
            'setores' => Setor::listAll(),
        ]);
    }

    /** Formulário para criar unidade. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/unidades/create', [
            'secretarias' => Secretaria::listAll(),
            'setores' => Setor::listAll(),
        ]);
    }

    /** Persiste nova unidade. */
    public function store(Request $request, array $params = []): void
    {
        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            Flash::set('danger', 'Nome é obrigatório.');
            redirect('/admin/unidades');
        }

        Unidade::create([
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'setor_id' => (string)$request->input('setor_id', ''),
            'name' => $name,
            'type' => (string)$request->input('type', ''),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Unidade criada.');
        redirect('/admin/unidades');
    }

    /** Atualiza unidade existente. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            Flash::set('danger', 'Nome é obrigatório.');
            redirect('/admin/unidades');
        }

        Unidade::update($id, [
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'setor_id' => (string)$request->input('setor_id', ''),
            'name' => $name,
            'type' => (string)$request->input('type', ''),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Unidade atualizada.');
        redirect('/admin/unidades');
    }
}

