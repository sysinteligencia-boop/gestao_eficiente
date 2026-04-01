<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Base para controllers da aplicação.
 *
 * Fornece helpers de resposta (HTML e JSON) usados pelos controllers concretos.
 */
abstract class Controller
{
    /**
     * Renderiza uma view dentro de um layout e envia como resposta HTML.
     *
     * @param string $view Nome/rota da view (ex: 'dashboard.index')
     * @param array $data Dados que serão extraídos pela view
     * @param string $layout Nome do layout a ser usado (padrão: 'adminlte')
     * @return void
     */
    protected function render(string $view, array $data = [], string $layout = 'adminlte'): void
    {
        Response::html(View::render($view, $data, $layout));
    }

    /**
     * Envia resposta JSON com código de status HTTP.
     *
     * @param array $payload Estrutura a ser serializada em JSON
     * @param int $status Código HTTP (padrão 200)
     * @return void
     */
    protected function json(array $payload, int $status = 200): void
    {
        Response::json($payload, $status);
    }
}

