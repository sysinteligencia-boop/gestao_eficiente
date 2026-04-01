<?php
declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Application entry point.
 *
 * Responsável por inicializar subsistemas essenciais (sessão, CSRF),
 * carregar as rotas e despachar a requisição para o roteador.
 */
final class App
{
    /**
     * Executa o ciclo de bootstrap e despacho da aplicação.
     *
     * - Define o fuso horário a partir da configuração `app.timezone`.
     * - Inicializa a sessão e o sistema CSRF.
     * - Carrega os arquivos de rotas (`web.php` e `api.php`).
     * - Despacha a requisição capturada ao `Router` e trata exceções.
     *
     * @return void
     */
    public static function run(): void
    {
        // Garantir timezone configurado (padrão UTC)
        date_default_timezone_set((string)config('app.timezone', 'UTC'));

        // Inicializa a sessão e o CSRF (proteções globais)
        Session::start();
        CSRF::boot();

        // Instancia o roteador e carrega as rotas do aplicativo
        $router = new Router();
        require BASE_PATH . '/routes/web.php';
        require BASE_PATH . '/routes/api.php';

        try {
            // Captura a requisição atual e envia ao roteador
            $router->dispatch(Request::capture());
        } catch (Throwable $e) {
            // Em modo debug exibe stack trace legível; caso contrário retorna mensagem genérica
            if ((bool)config('app.debug', false)) {
                http_response_code(500);
                header('Content-Type: text/html; charset=utf-8');
                echo '<!doctype html><html lang="pt-br"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
                echo '<title>Erro interno</title>';
                echo '<style>body{font-family:Arial,Helvetica,sans-serif;padding:16px}pre{white-space:pre-wrap;background:#111;color:#eee;padding:12px;border-radius:8px}</style>';
                echo '</head><body>';
                echo '<h1>Erro interno</h1>';
                echo '<pre>' . htmlspecialchars((string)$e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>';
                echo '</body></html>';
                return;
            }

            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
            echo 'Erro interno.';
        }
    }
}

