<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Representa a requisição HTTP atual.
 *
 * Contém método, path normalizado, query/body/arquivos e variáveis de server.
 */
final class Request
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query,
        public readonly array $body,
        public readonly array $files,
        public readonly array $server,
    ) {
    }

    /**
     * Captura a requisição global ($_SERVER, $_GET, $_POST, $_FILES) e a normaliza.
     *
     * @return self
     */
    public static function capture(): self
    {
        $server = $_SERVER;
        $method = strtoupper((string)($server['REQUEST_METHOD'] ?? 'GET'));

        // Suporte para _method em formulários (override de método)
        if ($method === 'POST' && isset($_POST['_method'])) {
            $override = strtoupper((string)$_POST['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                $method = $override;
            }
        }

        $uri = (string)($server['REQUEST_URI'] ?? '/');
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        // Remove base path da aplicação (quando não está no root)
        $basePath = app_base_path();
        if ($basePath !== '' && $basePath !== '/') {
            if (str_starts_with($path, $basePath)) {
                $path = substr($path, strlen($basePath)) ?: '/';
            }
        }

        $path = '/' . ltrim($path, '/');
        if ($path !== '/' && str_ends_with($path, '/')) {
            $path = rtrim($path, '/');
        }

        return new self(
            $method,
            $path,
            $_GET ?? [],
            $_POST ?? [],
            $_FILES ?? [],
            $server,
        );
    }

    /** Recupera valor de entrada (body ou query) */
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->body[$key] ?? $this->query[$key] ?? $default;
    }

    /** Retorna valor de header HTTP ou null */
    public function header(string $name): ?string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        $v = $this->server[$key] ?? null;
        return is_string($v) ? $v : null;
    }

    /** Indica se a requisição espera resposta JSON (Accept ou X-Requested-With) */
    public function expectsJson(): bool
    {
        $accept = (string)($this->header('Accept') ?? '');
        $xrw = (string)($this->header('X-Requested-With') ?? '');
        return str_contains($accept, 'application/json') || strtolower($xrw) === 'xmlhttprequest';
    }
}
