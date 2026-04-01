<?php
declare(strict_types=1);

namespace App\Core;

use Closure;
use RuntimeException;

/**
 * Simples roteador HTTP da aplicação.
 *
 * Suporta registro de rotas por método HTTP, parâmetros nomeados
 * no padrão `{param}` e execução de middleware encadeado.
 */
final class Router
{
    /** @var array Map de rotas por método HTTP */
    private array $routes = [];

    /** Registra rota GET. */
    public function get(string $pattern, string|Closure $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    /** Registra rota POST. */
    public function post(string $pattern, string|Closure $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    /** Registra rota PUT. */
    public function put(string $pattern, string|Closure $handler, array $middleware = []): void
    {
        $this->add('PUT', $pattern, $handler, $middleware);
    }

    /** Registra rota DELETE. */
    public function delete(string $pattern, string|Closure $handler, array $middleware = []): void
    {
        $this->add('DELETE', $pattern, $handler, $middleware);
    }

    /**
     * Normaliza o padrão de rota, converte parâmetros para regex e armazena a rota.
     *
     * @param string $method
     * @param string $pattern
     * @param string|Closure $handler
     * @param array $middleware
     * @return void
     */
    private function add(string $method, string $pattern, string|Closure $handler, array $middleware): void
    {
        $pattern = $pattern === '' ? '/' : $pattern;
        $pattern = '/' . ltrim($pattern, '/');
        if ($pattern !== '/' && str_ends_with($pattern, '/')) {
            $pattern = rtrim($pattern, '/');
        }

        // Converte {param} para named-captures em regex
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $regex = '#^' . $regex . '$#';

        $this->routes[$method][] = [
            'pattern' => $pattern,
            'regex' => $regex,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    /**
     * Despacha a requisição para a rota correspondente.
     *
     * @param Request $request
     * @return void
     */
    public function dispatch(Request $request): void
    {
        $candidates = $this->routes[$request->method] ?? [];

        foreach ($candidates as $route) {
            if (preg_match($route['regex'], $request->path, $matches) !== 1) {
                continue;
            }

            // Extrai parâmetros nomeados da regex
            $params = [];
            foreach ($matches as $k => $v) {
                if (is_string($k)) {
                    $params[$k] = $v;
                }
            }

            $pipeline = $this->buildMiddlewarePipeline(
                $route['middleware'],
                $route['handler'],
                $params
            );

            // Executa pipeline (middleware + handler)
            $pipeline($request);
            return;
        }

        // Nenhuma rota casou
        http_response_code(404);
        header('Content-Type: text/html; charset=utf-8');
        echo 'Página não encontrada.';
    }

    /**
     * Constrói closure que executa middlewares em cadeia e, por fim, o handler.
     *
     * @param array $middlewares Lista de middlewares (ex: ['Auth', 'Role:admin'])
     * @param string|Closure $handler Handler final (Closure ou 'Controller@method')
     * @param array $params Parâmetros extraídos da rota
     * @return Closure
     */
    private function buildMiddlewarePipeline(array $middlewares, string|Closure $handler, array $params): Closure
    {
        $core = function (Request $request) use ($handler, $params): void {
            if ($handler instanceof Closure) {
                $handler($request, $params);
                return;
            }

            if (str_contains($handler, '@') === false) {
                throw new RuntimeException('Handler inválido.');
            }

            [$class, $method] = explode('@', $handler, 2);
            $fqcn = 'App\\Controllers\\' . $class;
            if (!class_exists($fqcn)) {
                throw new RuntimeException('Controller não encontrado: ' . $fqcn);
            }

            $controller = new $fqcn();
            if (!method_exists($controller, $method)) {
                throw new RuntimeException('Método não encontrado: ' . $fqcn . '::' . $method);
            }

            $controller->$method($request, $params);
        };

        $pipeline = array_reduce(
            array_reverse($middlewares),
            function (Closure $next, string $middleware): Closure {
                return function (Request $request) use ($middleware, $next): void {
                    $name = $middleware;
                    $args = null;
                    if (str_contains($middleware, ':')) {
                        [$name, $args] = explode(':', $middleware, 2);
                    }

                    $fqcn = 'App\\Middleware\\' . $name;
                    if (!class_exists($fqcn)) {
                        throw new RuntimeException('Middleware não encontrado: ' . $fqcn);
                    }
                    $mw = new $fqcn();
                    $mw->handle($request, $next, $args);
                };
            },
            $core
        );

        return $pipeline;
    }
}
