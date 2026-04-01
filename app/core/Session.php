<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    public static function start(): void
    {
        $cfg = (array)config('security.session', []);

        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name((string)($cfg['name'] ?? 'APPSESSID'));

        $secure = (bool)($cfg['cookie_secure'] ?? false);
        $httponly = (bool)($cfg['cookie_httponly'] ?? true);
        $samesite = (string)($cfg['cookie_samesite'] ?? 'Lax');

        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => $httponly,
            'samesite' => $samesite,
        ]);

        self::ensureSessionSavePath();

        session_start();

        self::enforceIdleTimeout((int)($cfg['idle_timeout_seconds'] ?? 0));
    }

    private static function ensureSessionSavePath(): void
    {
        $handler = (string)ini_get('session.save_handler');
        if ($handler !== 'files') {
            return;
        }

        $fallback = BASE_PATH . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sessions';
        if (!is_dir($fallback)) {
            @mkdir($fallback, 0775, true);
        }
        if (is_dir($fallback) && is_writable($fallback)) {
            session_save_path($fallback);
            return;
        }

        $fallback2 = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'hmd_sessions';
        if (!is_dir($fallback2)) {
            @mkdir($fallback2, 0775, true);
        }
        if (is_dir($fallback2) && is_writable($fallback2)) {
            session_save_path($fallback2);
        }
    }

    private static function enforceIdleTimeout(int $idleSeconds): void
    {
        if ($idleSeconds <= 0) {
            return;
        }

        $now = time();
        $last = (int)($_SESSION['_last_activity'] ?? 0);
        if ($last > 0 && ($now - $last) > $idleSeconds) {
            session_unset();
            session_destroy();
            session_start();
        }

        $_SESSION['_last_activity'] = $now;
    }
}
