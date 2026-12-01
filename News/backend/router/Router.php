<?php

class Router
{
    private array $routes = [];

    // DECLARE A ROUTE
    public function add(
        string $method,
        string $path,
        callable $callback
    ): void {

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'callback' => $callback
        ];
    }

    // DIRECT THE REQUEST
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];

        $path = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $path = rtrim($path, '/') ?: '/';

        foreach ($this->routes as $route) {

            $pattern = preg_replace(
                '/\{id\}/',
                '([0-9]+)',
                $route['path']
            );

            if (
                preg_match(
                    '#^' . $pattern . '$#',
                    $path,
                    $matches
                )
                && $route['method'] === $method
            ) {

                array_shift($matches);

                call_user_func_array(
                    $route['callback'],
                    array_map('intval', $matches)
                );

                return;
            }
        }

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Route introuvable'
        ]);
    }
}
?>