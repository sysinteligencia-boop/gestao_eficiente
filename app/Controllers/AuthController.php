<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\DB;
use App\Core\Flash;
use App\Core\OperatorMonitor;
use App\Core\Request;

/**
 * Controller responsável por autenticação (login/logout).
 */
final class AuthController extends Controller
{
    /** Exibe formulário de login (redireciona se já autenticado). */
    public function loginForm(Request $request, array $params = []): void
    {
        if (Auth::check()) {
            redirect('/');
        }
        $this->render('auth/login', [], 'adminlte-auth');
    }

    /** Processa tentativa de login e registra presença do operador. */
    public function login(Request $request, array $params = []): void
    {
        $email = (string)$request->input('email', '');
        $password = (string)$request->input('password', '');

        if ($email === '' || $password === '') {
            Flash::set('danger', 'Informe e-mail e senha.');
            redirect('/login');
        }

        if (!Auth::attempt($email, $password)) {
            Flash::set('danger', 'Credenciais inválidas.');
            redirect('/login');
        }

        $uid = Auth::id();
        if ($uid !== null) {
            OperatorMonitor::log($uid, 'LOGIN', $request);
            OperatorMonitor::touchRequest($uid, $request);
        }

        Flash::set('success', 'Bem-vindo!');
        redirect('/');
    }

    /** Efetua logout do usuário e remove presença. */
    public function logout(Request $request, array $params = []): void
    {
        $uid = Auth::id();
        if ($uid !== null) {
            OperatorMonitor::log($uid, 'LOGOUT', $request);
            DB::query('DELETE FROM user_presence WHERE user_id = :id', ['id' => $uid]);
        }
        Auth::logout();
        Flash::set('success', 'Sessão encerrada.');
        redirect('/login');
    }
}

