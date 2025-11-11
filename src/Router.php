<?php

namespace App;

class Router {
    private array $routes = [];
    private static $instance = null;
    private Auth $auth;
    private Middleware $middleware;

    private function __construct() {
        $this->auth = Auth::getInstance();
        $this->middleware = new Middleware();
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function add(string $method, string $path, array $handler, ?string $middleware = null): void {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    public function dispatch(string $method, string $path): void {
        $method = strtoupper($method);
        
        // Remove base path from request
        $basePath = '/irna_site/public';
        if (strpos($path, $basePath) === 0) {
            $path = substr($path, strlen($basePath));
        }
        // Ensure path starts with /
        $path = '/' . ltrim($path, '/');
        
        // Debug information
        error_log("Method: " . $method);
        error_log("Path: " . $path);
        
        foreach ($this->routes as $route) {
            $pattern = $this->convertPathToRegex($route['path']);
            error_log("Checking route: " . $route['path'] . " with pattern: " . $pattern);
            
            if ($method === $route['method'] && preg_match($pattern, $path, $matches)) {
                // Check middleware
                if ($route['middleware']) {
                    $this->executeMiddleware($route['middleware']);
                }

                // Extract params from URL
                array_shift($matches); // Remove full match
                
                // Create controller instance and call method
                $controller = new $route['handler'][0]();
                $methodName = $route['handler'][1];
                
                $result = call_user_func_array([$controller, $methodName], $matches);
                // If controller returned array, assume JSON response expected
                if (is_array($result)) {
                    header('Content-Type: application/json');
                    echo json_encode($result);
                }
                return;
            }
        }

        // No route found
        $this->handleNotFound();
    }

    private function convertPathToRegex(string $path): string {
        // Convert URL parameters {param} to regex groups
        $pattern = preg_replace('/\{([^\/]+)\}/', '([^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function executeMiddleware(string $middleware): void {
        switch ($middleware) {
            case 'auth':
                $this->middleware->requireAuth();
                break;
            case 'admin':
                $this->middleware->requireAdmin();
                break;
            case 'superadmin':
                $this->middleware->requireSuperAdmin();
                break;
            case 'guest':
                $this->middleware->redirectIfAuthenticated();
                break;
        }
    }

    private function handleNotFound(): void {
        http_response_code(404);
        require dirname(__DIR__) . '/templates/errors/404.php';
        exit;
    }
}