<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Vienkāršs maršrutētājs ar {parametriem} un starpprogrammatūru (middleware).
 *   $r->get('/skolotajs/{slug}', [TutorController::class, 'show']);
 *   $r->group(['auth', 'tutor'], fn ($r) => ...);
 */
final class Router
{
    private array $routes = [];
    private array $groupMiddleware = [];

    public function get(string $path, array|\Closure $action, array $middleware = []): void
    {
        $this->add('GET', $path, $action, $middleware);
    }

    public function post(string $path, array|\Closure $action, array $middleware = []): void
    {
        $this->add('POST', $path, $action, $middleware);
    }

    public function match(array $methods, string $path, array|\Closure $action, array $middleware = []): void
    {
        foreach ($methods as $m) {
            $this->add($m, $path, $action, $middleware);
        }
    }

    public function group(array $middleware, \Closure $fn): void
    {
        $prev = $this->groupMiddleware;
        $this->groupMiddleware = array_merge($prev, $middleware);
        $fn($this);
        $this->groupMiddleware = $prev;
    }

    private function add(string $method, string $path, array|\Closure $action, array $middleware): void
    {
        $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', rtrim($path, '/') ?: '/');
        $this->routes[] = [
            'method' => $method,
            'regex' => '#^' . $pattern . '$#u',
            'action' => $action,
            'middleware' => array_merge($this->groupMiddleware, $middleware),
        ];
    }

    public function dispatch(Request $request): void
    {
        $allowed = false;
        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $request->path, $m)) {
                continue;
            }
            $allowed = true;
            $method = $request->method === 'HEAD' ? 'GET' : $request->method;
            if ($route['method'] !== $method) {
                continue;
            }
            $request->params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);

            if ($request->method === 'POST') {
                Csrf::verify($request);
            }
            foreach ($route['middleware'] as $mw) {
                Middleware::run($mw, $request);
            }

            $action = $route['action'];
            if ($action instanceof \Closure) {
                $action($request, ...array_values($request->params));
                return;
            }
            [$class, $fn] = $action;
            (new $class($request))->$fn(...array_values($request->params));
            return;
        }
        throw new HttpException($allowed ? 405 : 404);
    }
}
