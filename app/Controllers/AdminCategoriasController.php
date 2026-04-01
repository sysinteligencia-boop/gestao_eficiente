<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Categoria;

/** Controller para CRUD de categorias (admin). */
final class AdminCategoriasController extends Controller
{
    /** Lista categorias administrativas. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/categorias/index', [
            'items' => Categoria::listAllAdmin(),
        ]);
    }

    /** Formulário para criação de categoria. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/categorias/create');
    }

    /** Persiste nova categoria. */
    public function store(Request $request, array $params = []): void
    {
        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            Flash::set('danger', 'Nome é obrigatório.');
            redirect('/admin/categorias');
        }

        Categoria::create([
            'name' => $name,
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Categoria criada.');
        redirect('/admin/categorias');
    }

    /** Atualiza categoria existente. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            Flash::set('danger', 'Nome é obrigatório.');
            redirect('/admin/categorias');
        }

        Categoria::update($id, [
            'name' => $name,
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Categoria atualizada.');
        redirect('/admin/categorias');
    }
}

