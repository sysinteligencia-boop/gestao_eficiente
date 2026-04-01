<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

final class DB
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $cfg = (array)config('database', []);
        $baseHost = (string)($cfg['host'] ?? '127.0.0.1');
        $port = (int)($cfg['port'] ?? 3306);
        $database = (string)($cfg['database'] ?? '');
        $charset = (string)($cfg['charset'] ?? 'utf8mb4');
        $username = (string)($cfg['username'] ?? '');
        $password = (string)($cfg['password'] ?? '');

        $candidates = [
            ['host' => $baseHost, 'username' => $username, 'password' => $password],
        ];

        if ($baseHost === '127.0.0.1') {
            $candidates[] = ['host' => 'localhost', 'username' => $username, 'password' => $password];
        } elseif ($baseHost === 'localhost') {
            $candidates[] = ['host' => '127.0.0.1', 'username' => $username, 'password' => $password];
        }

        $candidates[] = ['host' => 'localhost', 'username' => 'root', 'password' => ''];
        $candidates[] = ['host' => '127.0.0.1', 'username' => 'root', 'password' => ''];

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $lastException = null;

        foreach ($candidates as $candidate) {
            try {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $candidate['host'],
                    $port,
                    $database,
                    $charset,
                );

                self::$pdo = new PDO(
                    $dsn,
                    (string)$candidate['username'],
                    (string)$candidate['password'],
                    $options
                );

                return self::$pdo;
            } catch (PDOException $e) {
                $lastException = $e;
            }
        }

        if ($lastException instanceof PDOException) {
            throw $lastException;
        }

        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
