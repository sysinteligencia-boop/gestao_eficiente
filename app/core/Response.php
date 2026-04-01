<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Helpers para envio de respostas HTTP (JSON e HTML).
 */
final class Response
{
    /** Envia payload como JSON com código HTTP */
    public static function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /** Envia conteúdo HTML com o código HTTP fornecido */
    public static function html(string $html, int $status = 200): void
    {
        http_response_code($status);
        header_remove('Content-Type');
        header('Content-Type: text/html; charset=utf-8');
        echo $html;
    }
}

