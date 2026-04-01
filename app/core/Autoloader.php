<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Autoloader simples para a aplicação.
 *
 * Registra um autoloader PSR-like que mapeia a namespace `App\` para o diretório
 * base da aplicação. Suporta fallback para arquivos em `core/` quando a
 * namespace mapeada for `App\Core`.
 */
final class Autoloader
{
    /**
     * Registra o autoloader com base no caminho raiz da aplicação.
     *
     * @param string $appBasePath Caminho absoluto até a pasta `app`
     * @return void
     */
    public static function register(string $appBasePath): void
    {
        spl_autoload_register(function (string $class) use ($appBasePath): void {
            $prefix = 'App\\';
            if (str_starts_with($class, $prefix) === false) {
                return;
            }

            // Converte namespace para caminho relativo
            $relative = substr($class, strlen($prefix));
            $relative = str_replace('\\', DIRECTORY_SEPARATOR, $relative);
            $file = rtrim($appBasePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $relative . '.php';

            if (is_file($file)) {
                require $file;
                return;
            }

            // Fallback para classes antigas localizadas em `app/core`
            $parts = explode(DIRECTORY_SEPARATOR, $relative);
            if (($parts[0] ?? '') === 'Core') {
                $parts[0] = 'core';
                $fallback = rtrim($appBasePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts) . '.php';
                if (is_file($fallback)) {
                    require $fallback;
                }
            }
        });
    }
}
