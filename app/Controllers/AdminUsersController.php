<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;
use App\Models\Role;
use App\Models\Secretaria;
use App\Models\Setor;
use App\Models\Unidade;
use App\Models\User;

/** Controller para CRUD de usuários administrativos. */
final class AdminUsersController extends Controller
{
    /** Lista todos os usuários. */
    public function index(Request $request, array $params = []): void
    {
        $this->render('admin/users/index', [
            'items' => User::listAll(),
        ]);
    }

    /** Formulário de criação de usuário. */
    public function create(Request $request, array $params = []): void
    {
        $this->render('admin/users/form', [
            'mode' => 'create',
            'user' => null,
            'roles' => Role::listAll(),
            'secretarias' => Secretaria::listAll(),
            'setores' => Setor::listAll(),
            'unidades' => Unidade::listAll(),
        ]);
    }

    /** Persiste novo usuário. */
    public function store(Request $request, array $params = []): void
    {
        $name = trim((string)$request->input('name', ''));
        $email = trim((string)$request->input('email', ''));
        $password = (string)$request->input('password', '');
        $roleId = (int)$request->input('role_id', 0);

        if ($name === '' || $email === '' || $password === '' || $roleId <= 0) {
            Flash::set('danger', 'Preencha nome, e-mail, senha e perfil.');
            redirect('/admin/usuarios/novo');
        }

        $id = User::create([
            'role_id' => $roleId,
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'setor_id' => (string)$request->input('setor_id', ''),
            'unidade_id' => (string)$request->input('unidade_id', ''),
            'name' => $name,
            'email' => $email,
            'phone' => (string)$request->input('phone', ''),
            'address_full' => (string)$request->input('address_full', ''),
            'job_title' => (string)$request->input('job_title', ''),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Usuário criado.');
        redirect('/admin/usuarios/' . $id . '/editar');
    }

    /** Formulário de edição de usuário. */
    public function edit(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $user = User::findById($id);
        if ($user === null) {
            http_response_code(404);
            echo 'Usuário não encontrado.';
            return;
        }

        $this->render('admin/users/form', [
            'mode' => 'edit',
            'user' => $user,
            'roles' => Role::listAll(),
            'secretarias' => Secretaria::listAll(),
            'setores' => Setor::listAll(),
            'unidades' => Unidade::listAll(),
        ]);
    }

    /** Atualiza os dados do usuário. */
    public function update(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        $email = trim((string)$request->input('email', ''));
        $roleId = (int)$request->input('role_id', 0);

        if ($name === '' || $email === '' || $roleId <= 0) {
            Flash::set('danger', 'Preencha nome, e-mail e perfil.');
            redirect('/admin/usuarios/' . $id . '/editar');
        }

        User::update($id, [
            'role_id' => $roleId,
            'secretaria_id' => (string)$request->input('secretaria_id', ''),
            'setor_id' => (string)$request->input('setor_id', ''),
            'unidade_id' => (string)$request->input('unidade_id', ''),
            'name' => $name,
            'email' => $email,
            'phone' => (string)$request->input('phone', ''),
            'address_full' => (string)$request->input('address_full', ''),
            'job_title' => (string)$request->input('job_title', ''),
            'is_active' => (int)$request->input('is_active', 1),
        ]);

        Flash::set('success', 'Usuário atualizado.');
        redirect('/admin/usuarios/' . $id . '/editar');
    }

    /** Atualiza a senha do usuário. */
    public function updatePassword(Request $request, array $params = []): void
    {
        $id = (int)($params['id'] ?? 0);
        $password = (string)$request->input('password', '');
        if ($password === '') {
            Flash::set('danger', 'Senha vazia.');
            redirect('/admin/usuarios/' . $id . '/editar');
        }

        User::updatePassword($id, password_hash($password, PASSWORD_DEFAULT));
        Flash::set('success', 'Senha atualizada.');
        redirect('/admin/usuarios/' . $id . '/editar');
    }
}
