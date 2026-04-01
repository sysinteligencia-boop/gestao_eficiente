<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/**
 * Helper estático para autenticação e autorização simples.
 *
 * Usa `$_SESSION['auth_user_id']` para manter o usuário autenticado e
 * fornece utilitários para verificar permissões por `role`.
 */
final class Auth
{
    /** Retorna ID do usuário autenticado ou null */
    public static function id(): ?int
    {
        $id = $_SESSION['auth_user_id'] ?? null;
        return is_int($id) ? $id : (is_numeric($id) ? (int)$id : null);
    }

    /** Verifica se há um usuário autenticado */
    public static function check(): bool
    {
        return self::id() !== null;
    }

    /** Retorna dados do usuário autenticado (com role) ou null */
    public static function user(): ?array
    {
        $id = self::id();
        if ($id === null) {
            return null;
        }
        return User::findWithRoleById($id);
    }

    /**
     * Tenta autenticar pelo par (email, password).
     * Em sucesso grava `auth_user_id` na sessão.
     */
    public static function attempt(string $email, string $password): bool
    {
        $user = User::findByEmail($email);
        if ($user === null) {
            return false;
        }

        if ((int)$user['is_active'] !== 1) {
            return false;
        }

        if (!password_verify($password, (string)$user['password_hash'])) {
            return false;
        }

        $_SESSION['auth_user_id'] = (int)$user['id'];
        if ((bool)config('security.session.regenerate_on_login', true)) {
            session_regenerate_id(true);
        }

        return true;
    }

    /** Desloga o usuário removendo o ID da sessão e gerando novo SID */
    public static function logout(): void
    {
        unset($_SESSION['auth_user_id']);
        session_regenerate_id(true);
    }

    /** Retorna a chave da role do usuário (ex: 'admin') ou null */
    public static function roleKey(): ?string
    {
        $u = self::user();
        return $u ? (string)$u['role_key'] : null;
    }

    /** Retorna o nível numérico da role do usuário (0 quando não autenticado) */
    public static function roleLevel(): int
    {
        $u = self::user();
        return $u ? (int)$u['role_level'] : 0;
    }

    /**
     * Verifica se o usuário atual tem uma role permitida.
     * Suporta lista CSV ("admin,editor") ou sufixo "+" (ex: "manager+")
     * que permite níveis maiores ou iguais.
     */
    public static function allowsRole(string $args): bool
    {
        $args = trim($args);
        if ($args === '') {
            return true;
        }

        $currentKey = self::roleKey();
        if ($currentKey === null) {
            return false;
        }

        if (str_ends_with($args, '+')) {
            $minKey = rtrim($args, '+');
            $minLevel = User::roleLevelByKey($minKey);
            return self::roleLevel() >= $minLevel;
        }

        $allowed = array_values(array_filter(array_map('trim', explode(',', $args))));
        return in_array($currentKey, $allowed, true);
    }
}

