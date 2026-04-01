<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth as AuthCore;
use App\Core\Request;
use Closure;

final class Role
{
    public function handle(Request $request, Closure $next, ?string $args = null): void
    {
        $args = (string)($args ?? '');

        if (!AuthCore::check()) {
            if ($request->expectsJson()) {
                http_response_code(401);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'error' => 'Não autenticado.'], JSON_UNESCAPED_UNICODE);
                return;
            }

            header('Location: ' . url('/login'));
            return;
        }

        if (!AuthCore::allowsRole($args)) {
            if ($request->expectsJson()) {
                http_response_code(403);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'error' => 'Sem permissão.'], JSON_UNESCAPED_UNICODE);
                return;
            }

            http_response_code(403);
            header('Content-Type: text/html; charset=utf-8');
            echo 'Acesso negado.';
            return;
        }

        $next($request);
    }
}

