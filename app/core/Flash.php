<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Mensagens flash de sessão (mensagens únicas para a próxima requisição).
 */
final class Flash
{
    /**
     * Define uma mensagem flash (ex: 'success', 'error')
     *
     * @param string $type
     * @param string $message
     * @return void
     */
    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * Consome (retorna e remove) a mensagem flash se presente.
     *
     * @return array|null
     */
    public static function consume(): ?array
    {
        $flash = $_SESSION['_flash'] ?? null;
        unset($_SESSION['_flash']);
        return is_array($flash) ? $flash : null;
    }
}

