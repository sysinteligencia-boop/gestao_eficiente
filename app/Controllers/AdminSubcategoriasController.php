<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Categoria;
use App\Models\Subcategoria;

/** Controller para CRUD de subcategorias (área administrativa). */
final class AdminSubcategoriasController extends Controller
{
    /** Lista subcategorias no admin. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/subcategorias/index', [
            'items' => Subcategoria::listAllAdmin(),
            'categorias' => Categoria::listAllAdmin(),
        ]);
    }

    /** Formulário de criação de subcategoria. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/subcategorias/create', [
            'categorias' => Categoria::listAllAdmin(),
        ]);
    }

    /** Persiste nova subcategoria. */
    public function store(Request $request, array $params = []): void
    {
        $name = trim((string)$request->input('name', ''));
        $categoriaId = (int)$request->input('categoria_id', 0);
        if ($name === '' || $categoriaId <= 0) {
            Flash::set('danger', 'Informe categoria e nome.');
            redirect('/admin/subcategorias');
        }

        Subcategoria::create([
            'categoria_id' => $categoriaId,
            'name' => $name,
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Subcategoria criada.');
        redirect('/admin/subcategorias');
    }

    /** Atualiza subcategoria existente. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        $categoriaId = (int)$request->input('categoria_id', 0);
        if ($name === '' || $categoriaId <= 0) {
            Flash::set('danger', 'Informe categoria e nome.');
            redirect('/admin/subcategorias');
        }

        Subcategoria::update($id, [
            'categoria_id' => $categoriaId,
            'name' => $name,
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Subcategoria atualizada.');
        redirect('/admin/subcategorias');
    }
}

