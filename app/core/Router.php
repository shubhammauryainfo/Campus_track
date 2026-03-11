<?php
// app/core/Router.php

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($basePath === '.' || $basePath === '/') {
            $basePath = '';
        }
        if ($basePath !== '' && strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
            if ($path === '') {
                $path = '/';
            }
        }

        foreach ($this->routes as $route) {
            $routeMethod = $route[0] ?? 'GET';
            $routePath = $route[1] ?? '/';
            $handler = $route[2] ?? '';
            $middleware = $route[3] ?? [];

            if ($routeMethod === $method && $routePath === $path) {
                if (!empty($middleware)) {
                    foreach ($middleware as $mw) {
                        if (is_callable($mw)) {
                            $mw();
                        }
                    }
                }

                [$controllerName, $action] = explode('@', $handler);
                $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

                if (!file_exists($controllerFile)) {
                    http_response_code(500);
                    echo 'Controller not found.';
                    return;
                }

                require_once $controllerFile;
                $controller = new $controllerName();

                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    echo 'Action not found.';
                    return;
                }

                $controller->$action();
                return;
            }
        }

        http_response_code(404);
        echo 'Page not found.';
    }
}
