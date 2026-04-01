<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Secretaria;
use App\Models\Setor;
use App\Models\User;

/** Controller para gestão de setores (admin). */
final class AdminSetoresController extends Controller
{
    /** Lista setores, secretarias e usuários relacionados. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/setores/index', [
            'items' => Setor::listAll(),
            'secretarias' => Secretaria::listAll(),
            'users' => User::listByRoleKey('DIRETOR') + User::listByRoleKey('SETOR') + User::listByRoleKey('TECNICO'),
        ]);
    }

    /** Formulário de criação de setor. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/setores/create', [
            'secretarias' => Secretaria::listAll(),
            'users' => User::listByRoleKey('DIRETOR') + User::listByRoleKey('SETOR') + User::listByRoleKey('TECNICO'),
        ]);
    }

    /** Persiste novo setor. */
    public function store(Request $request, array $params = []): void
    {
        $name = trim((string)$request->input('name', ''));
        $secretariaId = (int)$request->input('secretaria_id', 0);

        if ($name === '' || $secretariaId <= 0) {
            Flash::set('danger', 'Informe secretaria e nome.');
            redirect('/admin/setores');
        }

        Setor::create([
            'secretaria_id' => $secretariaId,
            'name' => $name,
            'responsible_user_id' => (string)$request->input('responsible_user_id', ''),
            'email' => (string)$request->input('email', ''),
            'phone' => (string)$request->input('phone', ''),
            'address_full' => (string)$request->input('address_full', ''),
            'latitude' => (string)$request->input('latitude', ''),
            'longitude' => (string)$request->input('longitude', ''),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Setor criado.');
        redirect('/admin/setores');
    }

    /** Atualiza setor existente. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        $secretariaId = (int)$request->input('secretaria_id', 0);

        if ($name === '' || $secretariaId <= 0) {
            Flash::set('danger', 'Informe secretaria e nome.');
            redirect('/admin/setores');
        }

        Setor::update($id, [
            'secretaria_id' => $secretariaId,
            'name' => $name,
            'responsible_user_id' => (string)$request->input('responsible_user_id', ''),
            'email' => (string)$request->input('email', ''),
            'phone' => (string)$request->input('phone', ''),
            'address_full' => (string)$request->input('address_full', ''),
            'latitude' => (string)$request->input('latitude', ''),
            'longitude' => (string)$request->input('longitude', ''),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Setor atualizado.');
        redirect('/admin/setores');
    }
}
