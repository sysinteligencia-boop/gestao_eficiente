<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Core\Request;

/**
 * Controller para gerenciamento do perfil do usuário autenticado.
 */
final class ProfileController extends Controller
{
    /** Mostra formulário de edição do perfil do usuário atual. */
    public function edit(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $this->render('profile/edit', [
            'user' => $user,
        ]);
    }

    /** Processa atualização de dados do perfil e upload de avatar. */
    public function update(Request $request, array $params = []): void
    {
        $user = Auth::user();
        if ($user === null) {
            redirect('/login');
        }

        $id = (int)($user['id'] ?? 0);
        $name = trim((string)$request->input('name', ''));
        $email = trim((string)$request->input('email', ''));
        $phone = trim((string)$request->input('phone', ''));
        $password = (string)$request->input('password', '');
        $passwordConfirm = (string)$request->input('password_confirm', '');

        if (empty($name) || empty($email)) {
            Flash::set('danger', 'Nome e e-mail são obrigatórios.');
            redirect('/perfil/editar');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flash::set('danger', 'E-mail inválido.');
            redirect('/perfil/editar');
        }

        // Verificar se e-mail já pertence a outro usuário
        $existing = \App\Models\User::findByEmail($email);
        if ($existing && (int)$existing['id'] !== $id) {
            Flash::set('danger', 'E-mail já utilizado por outro usuário.');
            redirect('/perfil/editar');
        }

        $data = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
        ];

        // Se preencheu senha, validar e atualizar
        if ($password !== '') {
            if ($password !== $passwordConfirm) {
                Flash::set('danger', 'Senha e confirmação não conferem.');
                redirect('/perfil/editar');
            }
            if (strlen($password) < 6) {
                Flash::set('danger', 'A senha deve ter pelo menos 6 caracteres.');
                redirect('/perfil/editar');
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        // Upload de foto (se enviado)
        if (!empty($_FILES['photo']['name'])) {
            $uploadDir = BASE_PATH . '/public/uploads/avatars/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array(strtolower($ext), $allowed, true)) {
                Flash::set('danger', 'Formato de imagem inválido. Use JPG, PNG ou GIF.');
                redirect('/perfil/editar');
            }
            $filename = 'user_' . $id . '_' . time() . '.' . $ext;
            $dest = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                $data['photo'] = $filename;
            } else {
                Flash::set('danger', 'Erro ao fazer upload da foto.');
                redirect('/perfil/editar');
            }
        }

        \App\Models\User::updateProfile($id, $data);
        Flash::set('success', 'Dados atualizados com sucesso.');
        redirect('/perfil/editar');
    }
}
