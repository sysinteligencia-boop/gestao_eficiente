<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Secretaria;
use App\Models\User;

/** Controller para gestão de secretarias (admin). */
final class AdminSecretariasController extends Controller
{
    /** Lista secretarias e seus secretários. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/secretarias/index', [
            'items' => Secretaria::listAll(),
            'secretarios' => User::listByRoleKey('SECRETARIO'),
        ]);
    }

    /** Formulário de criação de secretaria. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/secretarias/create', [
            'secretarios' => User::listByRoleKey('SECRETARIO'),
        ]);
    }

    /** Persiste nova secretaria. */
    public function store(Request $request, array $params = []): void
    {
        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            Flash::set('danger', 'Nome é obrigatório.');
            redirect('/admin/secretarias');
        }

        Secretaria::create([
            'name' => $name,
            'secretary_user_id' => (string)$request->input('secretary_user_id', ''),
            'email' => (string)$request->input('email', ''),
            'phone' => (string)$request->input('phone', ''),
            'address_full' => (string)$request->input('address_full', ''),
            'latitude' => (string)$request->input('latitude', ''),
            'longitude' => (string)$request->input('longitude', ''),
            'sla_hours_default' => (int)$request->input('sla_hours_default', 48),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Secretaria criada.');
        redirect('/admin/secretarias');
    }

    /** Atualiza secretaria existente. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        if ($name === '') {
            Flash::set('danger', 'Nome é obrigatório.');
            redirect('/admin/secretarias');
        }

        Secretaria::update($id, [
            'name' => $name,
            'secretary_user_id' => (string)$request->input('secretary_user_id', ''),
            'email' => (string)$request->input('email', ''),
            'phone' => (string)$request->input('phone', ''),
            'address_full' => (string)$request->input('address_full', ''),
            'latitude' => (string)$request->input('latitude', ''),
            'longitude' => (string)$request->input('longitude', ''),
            'sla_hours_default' => (int)$request->input('sla_hours_default', 48),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Secretaria atualizada.');
        redirect('/admin/secretarias');
    }
}
