<?php

namespace App;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $this->normalize($path),
            'handler' => $handler,
        ];
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $this->normalize(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

        foreach ($this->routes as $route) {
            if ($method !== $route['method']) {
                continue;
            }

            if ($path === $route['path']) {
                call_user_func($route['handler']);
                return;
            }

            // simple parameter support:
            $pattern = preg_replace('#\{[^/]+\}#', '([^/]+)', $route['path']);
            $pattern = "#^{$pattern}$#";

            if (preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                call_user_func_array($route['handler'], $matches);
                return;
            }
        }

        http_response_code(404);
        echo "404 Not Found";
    }

    private function normalize(string $path): string
    {
        return '/' . trim($path, '/');
    }
}
