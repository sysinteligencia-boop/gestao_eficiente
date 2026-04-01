<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\CSRF as CSRFCore;
use App\Core\Request;
use Closure;

final class CSRF
{
    public function handle(Request $request, Closure $next, ?string $args = null): void
    {
        if (in_array($request->method, ['GET', 'HEAD', 'OPTIONS'], true)) {
            $next($request);
            return;
        }

        $token = $request->body['_csrf'] ?? $request->header('X-CSRF-Token');
        if (!CSRFCore::validate(is_string($token) ? $token : null)) {
            if ($request->expectsJson()) {
                http_response_code(419);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'error' => 'CSRF inválido.'], JSON_UNESCAPED_UNICODE);
                return;
            }

            http_response_code(419);
            header('Content-Type: text/html; charset=utf-8');
            echo 'CSRF inválido.';
            return;
        }

        $next($request);
    }
}

