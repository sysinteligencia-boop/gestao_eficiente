<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Categoria;
use App\Models\Secretaria;
use App\Models\Sla;
use App\Models\Subcategoria;

/** Controller para regras de SLA (admin). */
final class AdminSlaController extends Controller
{
    /** Lista regras de SLA. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/sla/index', [
            'items' => Sla::listAllAdmin(),
            'secretarias' => Secretaria::listAll(),
            'categorias' => Categoria::listAllAdmin(),
            'subcategorias' => Subcategoria::listAllAdmin(),
        ]);
    }

    /** Formulário para criar regra de SLA. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/sla/create', [
            'secretarias' => Secretaria::listAll(),
            'categorias' => Categoria::listAllAdmin(),
            'subcategorias' => Subcategoria::listAllAdmin(),
        ]);
    }

    /** Persiste nova regra de SLA. */
    public function store(Request $request, array $params = []): void
    {
        $hours = (int)$request->input('hours', 0);
        if ($hours <= 0) {
            Flash::set('danger', 'Horas inválidas.');
            redirect('/admin/sla');
        }

        Sla::create([
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'categoria_id' => (string)$request->input('categoria_id', ''),
            'subcategoria_id' => (string)$request->input('subcategoria_id', ''),
            'hours' => $hours,
        ]);

        Flash::set('success', 'Regra de SLA criada.');
        redirect('/admin/sla');
    }

    /** Remove regra de SLA por id. */
    public function delete(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        Sla::delete($id);
        Flash::set('success', 'Regra removida.');
        redirect('/admin/sla');
    }
}

