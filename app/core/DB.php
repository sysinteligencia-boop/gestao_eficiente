<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

/**
 * Wrapper simples para PDO com utilitários de conexão e validação de parâmetros.
 *
 * - Tenta múltiplas combinações de host/usuário para facilitar ambientes locais.
 * - Configura timezone do MySQL com base em `app.timezone` quando possível.
 */
final class DB
{
    private static ?PDO $pdo = null;

    /**
     * Retorna uma instância PDO singleton configurada.
     *
     * @return PDO
     * @throws PDOException em falha de conexão
     */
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

        // Candidates facilitam desenvolvimento local (variantes de host/credenciais)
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

                // Tenta ajustar timezone do MySQL para corresponder ao app
                $tzName = (string)config('app.timezone', 'UTC');
                try {
                    $tz = new \DateTimeZone($tzName);
                    $now = new \DateTimeImmutable('now', $tz);
                    $offsetSeconds = $tz->getOffset($now);
                    $sign = $offsetSeconds >= 0 ? '+' : '-';
                    $abs = abs($offsetSeconds);
                    $hh = (int)floor($abs / 3600);
                    $mm = (int)floor(($abs % 3600) / 60);
                    $mysqlTz = sprintf('%s%02d:%02d', $sign, $hh, $mm);
                    self::$pdo->exec("SET time_zone = '" . $mysqlTz . "'");
                } catch (\Throwable $e) {
                    // Ignorar falha de timezone do MySQL
                }

                return self::$pdo;
            } catch (PDOException $e) {
                $lastException = $e;
            }
        }

        throw $lastException ?? new PDOException('Erro ao conectar no banco');
    }

    /**
     * Prepara e executa uma query PDO validando parâmetros nomeados.
     *
     * @param string $sql
     * @param array $params
     * @return PDOStatement
     * @throws PDOException
     */
    public static function query(string $sql, array $params = []): PDOStatement
    {
        try {
            $stmt = self::pdo()->prepare($sql);

            // Valida se todos os placeholders possuem parâmetro correspondente
            self::validateParams($sql, $params);

            $stmt->execute($params);

            return $stmt;

        } catch (PDOException $e) {

            // Log detalhado para auxiliar debug local
            error_log("===== ERRO PDO =====");
            error_log("SQL: " . $sql);
            error_log("PARAMS: " . print_r($params, true));
            error_log("ERRO: " . $e->getMessage());

            throw new PDOException(
                "Erro na query: " . $e->getMessage()
            );
        }
    }

    /**
     * Valida se os parâmetros fornecidos batem com os placeholders na query.
     * Lance exceções quando faltar ou sobrar parâmetros.
     *
     * @param string $sql
     * @param array $params
     * @return void
     * @throws PDOException
     */
    private static function validateParams(string $sql, array $params): void
    {
        preg_match_all('/:\w+/', $sql, $matches);

        $placeholders = array_unique($matches[0]);

        // Remove ":" dos nomes
        $placeholders = array_map(fn($p) => ltrim($p, ':'), $placeholders);

        $paramKeys = array_keys($params);

        // Faltando parâmetro
        foreach ($placeholders as $p) {
            if (!in_array($p, $paramKeys)) {
                throw new PDOException("Parâmetro faltando: :$p");
            }
        }

        // Parâmetro sobrando
        foreach ($paramKeys as $key) {
            if (!in_array($key, $placeholders)) {
                throw new PDOException("Parâmetro não usado na query: $key");
            }
        }
    }
}