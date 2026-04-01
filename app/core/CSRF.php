<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Gerencia token CSRF para formulários.
 *
 * - `boot()` garante que exista um token na sessão.
 * - `token()` retorna o token atual.
 * - `validate()` compara o token enviado com o armazenado.
 */
final class CSRF
{
    /** Inicializa token CSRF na sessão, caso não exista */
    public static function boot(): void
    {
        $key = (string)config('security.csrf.token_key', '_csrf');
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = bin2hex(random_bytes(32));
        }
    }

    /** Retorna o token CSRF atual (string vazia quando ausente) */
    public static function token(): string
    {
        $key = (string)config('security.csrf.token_key', '_csrf');
        return (string)($_SESSION[$key] ?? '');
    }

    /** Valida token recebido usando comparação segura `hash_equals` */
    public static function validate(?string $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }
        return hash_equals(self::token(), $token);
    }

    /** Retorna HTML do campo oculto para inclusão em formulários */
    public static function input(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(self::token()) . '">';
    }
}

