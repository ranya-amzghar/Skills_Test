<?php

class Router{
    private array $routes = [];

    /**
     * Register a route with an HTTP method, path pattern, and handler.
     */
    public function add(string $method, string $path, callable|array $handler): void{
        $normalizedPath = $this->normalizePath($path);

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $normalizedPath,
            'pattern' => $this->compilePattern($normalizedPath),
            'handler' => $handler,
        ];
    }

    /**
     * Match the current HTTP request against registered routes and invoke its handler.
     */
    public function dispatch(): void{
        $requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestPath = $this->resolvePath();
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['pattern'], $requestPath, $matches)) {
                continue;
            }

            if ($route['method'] !== $requestMethod) {
                $pathMatched = true;
                continue;
            }

            array_shift($matches);
            $params = array_map(
                static fn(string $value): int|string => ctype_digit($value) ? (int) $value : $value,
                $matches
            );

            $this->invokeHandler($route['handler'], $params);
            return;
        }

        if ($pathMatched) {
            $this->sendJsonError(405, 'Méthode non autorisée');
            return;
        }

        $this->sendJsonError(404, 'Route introuvable');
    }

    /**
     * Normalize a route or request path to start with a single leading slash.
     */
    private function normalizePath(string $path): string{
        $trimmed = trim($path, '/');
        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    /**
     * Convert a route path with {param} placeholders into a full-match regex.
     */
    private function compilePattern(string $path): string{
        if ($path === '/') {
            return '#^/$#';
        }

        $segments = explode('/', ltrim($path, '/'));
        $regexSegments = array_map(
            static function (string $segment): string {
                if (preg_match('/^\{[a-zA-Z_][a-zA-Z0-9_]*\}$/', $segment)) {
                    return '([^/]+)';
                }
                return preg_quote($segment, '#');
            },
            $segments
        );

        return '#^/' . implode('/', $regexSegments) . '$#';
    }

    /**
     * Extract the route path relative to the front controller script.
     */
    private function resolvePath(): string{
        if (!empty($_SERVER['PATH_INFO'])) {
            return $this->normalizePath($_SERVER['PATH_INFO']);
        }

        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

        if ($scriptName !== '' && str_ends_with($scriptName, '.php') && str_starts_with($uriPath, $scriptName)) {
            return $this->normalizePath(substr($uriPath, strlen($scriptName)));
        }

        if ($scriptName !== '') {
            $baseDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
            if ($baseDir !== '' && $baseDir !== '/' && str_starts_with($uriPath, $baseDir)) {
                return $this->normalizePath(substr($uriPath, strlen($baseDir)));
            }
        }

        return $this->normalizePath($uriPath);
    }

    /**
     * Invoke the matched route handler and translate exceptions into JSON error responses.
     */
    private function invokeHandler(callable|array $handler, array $params): void{
        try {
            call_user_func_array($handler, $params);
        } catch (InvalidArgumentException $e) {
            $this->sendJsonError(400, $e->getMessage());
        } catch (TypeError $e) {
            $this->sendJsonError(400, 'Paramètre invalide');
        } catch (Throwable $e) {
            $this->sendJsonError(500, $e->getMessage());
        }
    }

    /**
     * Send a JSON error payload with the specified HTTP status code.
     */
    private function sendJsonError(int $statusCode, string $message): void{
        http_response_code($statusCode);
        echo json_encode([
            'success' => false,
            'message' => $message,
        ]);
    }
}
