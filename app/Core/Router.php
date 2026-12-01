<?php
declare(strict_types=1);

/**
 * Router sederhana mirip CodeIgniter 4 namun sangat ringkas & mudah dipahami.
 * Contoh penggunaan:
 *   $routes->get('/', 'HomeController::index');
 *   $routes->get('/event/{slug}', 'EventController::detail');
 *   $routes->any('/api/kompakbima/{subpath}', 'KompakbimaController::api');
 */
class Router
{
    /** @var array<int, array{methods: string[], pattern: string, handler: string}> */
    private array $routes = [];

    /** @var callable|string|null */
    private $notFoundHandler = null;

    public function get(string $pattern, string $handler): self
    {
        return $this->add(['GET', 'HEAD'], $pattern, $handler);
    }

    public function post(string $pattern, string $handler): self
    {
        return $this->add(['POST'], $pattern, $handler);
    }

    public function any(string $pattern, string $handler): self
    {
        return $this->add(['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'], $pattern, $handler);
    }

    public function set404(string $handler): self
    {
        $this->notFoundHandler = $handler;
        return $this;
    }

    private function add(array $methods, string $pattern, string $handler): self
    {
        $normalized = '/' . trim($pattern, '/');
        if ($normalized !== '/') {
            $normalized = rtrim($normalized, '/');
        }
        $this->routes[] = [
            'methods' => $methods,
            'pattern' => $normalized,
            'handler' => $handler,
        ];
        return $this;
    }

    public static function resolveRequestPath(?string $overridePath = null): string
    {
        if ($overridePath !== null && $overridePath !== '') {
            $path = '/' . ltrim($overridePath, '/');
        } elseif (!empty($_GET['route']) && is_string($_GET['route'])) {
            $path = '/' . ltrim($_GET['route'], '/');
        } else {
            $rawUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
            $path = $rawUri;
            if (BASE_URL !== '' && str_starts_with($path, BASE_URL)) {
                $path = substr($path, strlen(BASE_URL));
            }
        }

        $path = '/' . trim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }
        return $path;
    }

    public function dispatch(string $method, string $requestPath): void
    {
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if (!in_array($method, $route['methods'], true)) {
                continue;
            }

            $params = $this->matchPattern($route['pattern'], $requestPath);
            if ($params === null) {
                continue;
            }

            $this->invokeHandler($route['handler'], $params, $requestPath);
            return;
        }

        if ($this->notFoundHandler !== null) {
            $this->invokeHandler((string)$this->notFoundHandler, [], $requestPath);
            return;
        }

        http_response_code(404);
        echo '404 Halaman tidak ditemukan.';
    }

    /**
     * Cocokkan pola URL dengan parameter {nama} (atau {subpath} untuk multi-segmen).
     */
    private function matchPattern(string $pattern, string $requestPath): ?array
    {
        if ($pattern === $requestPath) {
            return [];
        }

        $regex = preg_replace_callback('/\{([a-zA-Z0-9_]+)\}/', function (array $m): string {
            if ($m[1] === 'subpath' || $m[1] === 'any') {
                return '(?P<' . $m[1] . '>.+)';
            }
            return '(?P<' . $m[1] . '>[^/]+)';
        }, $pattern);

        if ($regex === null) {
            return null;
        }

        if (preg_match('#^' . $regex . '$#', $requestPath, $matches) !== 1) {
            return null;
        }

        $params = [];
        foreach ($matches as $key => $val) {
            if (is_string($key)) {
                $params[] = $val;
            }
        }
        return $params;
    }

    private function invokeHandler(string $handler, array $params, string $requestPath): void
    {
        if (!str_contains($handler, '::')) {
            throw new RuntimeException("Format handler route tidak valid: {$handler}");
        }

        [$controllerName, $action] = explode('::', $handler, 2);
        if (!class_exists($controllerName)) {
            throw new RuntimeException("Controller tidak ditemukan: {$controllerName}");
        }

        $controller = new $controllerName($requestPath);
        if (!method_exists($controller, $action)) {
            throw new RuntimeException("Method {$controllerName}::{$action}() tidak ditemukan.");
        }

        $controller->{$action}(...$params);
    }
}
