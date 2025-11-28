<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $middlewares = [];
    
    public function get(string $path, array $handler, array $middlewares = []): self
    {
        return $this->addRoute('GET', $path, $handler, $middlewares);
    }
    
    public function post(string $path, array $handler, array $middlewares = []): self
    {
        return $this->addRoute('POST', $path, $handler, $middlewares);
    }
    
    public function put(string $path, array $handler, array $middlewares = []): self
    {
        return $this->addRoute('PUT', $path, $handler, $middlewares);
    }
    
    public function delete(string $path, array $handler, array $middlewares = []): self
    {
        return $this->addRoute('DELETE', $path, $handler, $middlewares);
    }
    
    private function addRoute(string $method, string $path, array $handler, array $middlewares): self
    {
        $this->routes[] = [
            'method'      => $method,
            'path'        => $path,
            'handler'     => $handler,
            'middlewares' => $middlewares,
        ];
        return $this;
    }
    
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = parse_url($requestUri, PHP_URL_PATH) ?: '/';
        $uri = rtrim($uri, '/') ?: '/';
        
        // Handle PUT/DELETE from POST with _method field
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }
        
        foreach ($this->routes as $route) {
            $params = $this->matchRoute($route['path'], $uri);
            
            if ($route['method'] === $method && $params !== false) {
                // Run middlewares
                foreach ($route['middlewares'] as $middleware) {
                    $middlewareClass = "App\\Core\\Middleware\\{$middleware}";
                    if (class_exists($middlewareClass)) {
                        $mw = new $middlewareClass();
                        $mw->handle();
                    }
                }

                [$controller, $action] = $route['handler'];
                $controllerClass = "App\\Controllers\\{$controller}";

                if (class_exists($controllerClass)) {
                    $instance = new $controllerClass();
                    if (method_exists($instance, $action)) {
                        call_user_func_array([$instance, $action], $params);
                        return;
                    }
                }

                $this->notFound();
                return;
            }
        }
        
        $this->notFound();
    }
    
    private function matchRoute(string $routePath, string $uri): array|false
    {
        $routeParts = explode('/', trim($routePath, '/'));
        $uriParts = explode('/', trim($uri, '/'));
        
        if (count($routeParts) !== count($uriParts)) {
            return false;
        }
        
        $params = [];
        
        foreach ($routeParts as $index => $part) {
            if (str_starts_with($part, '{') && str_ends_with($part, '}')) {
                $params[] = $uriParts[$index];
            } elseif ($part !== $uriParts[$index]) {
                return false;
            }
        }
        
        return $params;
    }
    
    private function notFound(): void
    {
        http_response_code(404);
        require BASE_PATH . '/src/Views/errors/404.php';
    }
}
