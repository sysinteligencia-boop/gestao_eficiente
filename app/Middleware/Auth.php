<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth as AuthCore;
use App\Core\OperatorMonitor;
use App\Core\Request;
use Closure;

final class Auth
{
    public function handle(Request $request, Closure $next, ?string $args = null): void
    {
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

        $uid = AuthCore::id();
        if ($uid !== null) {
            OperatorMonitor::touchRequest($uid, $request);
        }

        $next($request);
    }
}

