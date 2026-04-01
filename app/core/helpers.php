<?php
declare(strict_types=1);

/**
 * Recupera valor de configuração usando notação pontuada (ex: 'app.timezone').
 * Carrega os arquivos de configuração na primeira chamada.
 *
 * @param string $key
 * @param mixed|null $default
 * @return mixed
 */
function config(string $key, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = [
            'app' => require BASE_PATH . '/config/app.php',
            'database' => require BASE_PATH . '/config/database.php',
            'security' => require BASE_PATH . '/config/security.php',
        ];
    }

    $segments = explode('.', $key);
    $value = $config;
    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

/** HTML-escape seguro para saída em templates. */
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Retorna o path base onde a aplicação está montada (ex: '/helpdesk'). */
function app_base_path(): string
{
    $baseUrl = (string)config('app.base_url', '');
    $path = parse_url($baseUrl, PHP_URL_PATH);
    if (is_string($path) && $path !== '' && $path !== '/') {
        return rtrim($path, '/');
    }

    $scriptName = (string)($_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    return $dir === '' ? '' : $dir;
}

/** Retorna a URL base da aplicação (inclui esquema e host). */
function app_base_url(): string
{
    $baseUrl = trim((string)config('app.base_url', ''));
    if ($baseUrl !== '') {
        return rtrim($baseUrl, '/');
    }

    $host = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
    $https = (string)($_SERVER['HTTPS'] ?? '');
    $scheme = ($https !== '' && strtolower($https) !== 'off') ? 'https' : 'http';

    return $scheme . '://' . $host . app_base_path();
}

/** Constrói URL completa a partir de um path relativo. */
function url(string $path = ''): string
{
    $base = rtrim(app_base_url(), '/');
    $path = ltrim($path, '/');
    return $base . ($path !== '' ? '/' . $path : '');
}

/** Redireciona para outra rota/URL e encerra a execução. */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/** Formata data/hora no padrão brasileiro (d/m/Y H:i). */
function dt_br(?string $value, bool $withTime = true): string
{
    if ($value === null || trim($value) === '') {
        return '—';
    }

    try {
        $tz = new DateTimeZone((string)config('app.timezone', 'UTC'));
        $dt = new DateTimeImmutable($value);
        $dt = $dt->setTimezone($tz);
        return $dt->format($withTime ? 'd/m/Y H:i' : 'd/m/Y');
    } catch (Throwable $e) {
        return (string)$value;
    }
}

/** Retorna instância singleton de `Request` representando a requisição atual. */
function request(): \App\Core\Request
{
    static $request = null;
    if ($request === null) {
        $request = \App\Core\Request::capture();
    }
    return $request;
}
