<?php
declare(strict_types=1);

namespace App\Core;

final class OperatorMonitor
{
    private static bool $booted = false;

    private static function boot(): void
    {
        if (self::$booted) {
            return;
        }
        self::$booted = true;

        DB::query(
            'CREATE TABLE IF NOT EXISTS user_presence (
                user_id INT UNSIGNED NOT NULL,
                last_seen_at DATETIME NOT NULL,
                last_ip VARCHAR(64) NULL,
                last_path VARCHAR(255) NULL,
                PRIMARY KEY (user_id),
                KEY ix_user_presence_seen (last_seen_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );

        DB::query(
            'CREATE TABLE IF NOT EXISTS user_audit_log (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                user_id INT UNSIGNED NOT NULL,
                action VARCHAR(60) NOT NULL,
                method VARCHAR(10) NULL,
                path VARCHAR(255) NULL,
                ip_address VARCHAR(64) NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY ix_user_audit_user (user_id),
                KEY ix_user_audit_created (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    private static function ipFromServer(array $server): ?string
    {
        $ip = $server['REMOTE_ADDR'] ?? null;
        if (!is_string($ip) || trim($ip) === '') {
            return null;
        }
        return substr(trim($ip), 0, 64);
    }

    public static function touchRequest(int $userId, Request $request): void
    {
        self::boot();

        $ip = self::ipFromServer($request->server);
        $path = substr((string)$request->path, 0, 255);

        DB::query(
            'INSERT INTO user_presence (user_id, last_seen_at, last_ip, last_path)
             VALUES (:uid, NOW(), :ip, :path)
             ON DUPLICATE KEY UPDATE last_seen_at = NOW(), last_ip = VALUES(last_ip), last_path = VALUES(last_path)',
            [
                'uid' => $userId,
                'ip' => $ip,
                'path' => $path,
            ]
        );

        DB::query(
            'INSERT INTO user_audit_log (user_id, action, method, path, ip_address, created_at)
             VALUES (:uid, :action, :method, :path, :ip, NOW())',
            [
                'uid' => $userId,
                'action' => 'REQUEST',
                'method' => substr((string)$request->method, 0, 10),
                'path' => $path,
                'ip' => $ip,
            ]
        );
    }

    public static function log(int $userId, string $action, Request $request, array $meta = []): void
    {
        self::boot();

        $ip = self::ipFromServer($request->server);
        $path = substr((string)$request->path, 0, 255);

        DB::query(
            'INSERT INTO user_audit_log (user_id, action, method, path, ip_address, created_at)
             VALUES (:uid, :action, :method, :path, :ip, NOW())',
            [
                'uid' => $userId,
                'action' => substr($action, 0, 60),
                'method' => substr((string)$request->method, 0, 10),
                'path' => $path,
                'ip' => $ip,
            ]
        );
    }
}
