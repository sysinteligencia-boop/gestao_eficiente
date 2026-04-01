<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): string
    {
        $viewFile = BASE_PATH . '/app/views/' . ltrim($view, '/') . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View não encontrada: ' . $view);
        }

        $globals = [
            'authUser' => Auth::user(),
            'flash' => Flash::consume(),
        ];

        $content = self::capture($viewFile, array_merge($globals, $data));

        $layoutFile = BASE_PATH . '/app/views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            return $content;
        }

        return self::capture($layoutFile, array_merge($globals, $data, [
            'content' => $content,
        ]));
    }

    private static function capture(string $file, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string)ob_get_clean();
    }
}

