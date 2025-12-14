<?php

namespace Core;

use App\Exceptions\RouterException;
use Core\Intent\RedirectIntent;

class Router {
    private array $routes = [];
    private Request $request;

    public function __construct(Request $request) {
        $this->request = $request;
        require_once __DIR__ . '/../routes/web.php';
    }

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    public function post($path, $handler) {
        $this->routes['POST'][$path] = $handler;
    }

    public function routing(): array | RedirectIntent {
        $method = $this->request->method();
        $path = $this->request->path();

        $handler = $this->routes[$method][$path] ?? false;

        if ( !$handler ) {
            // throw new RouterException('404 Not Found', 404);
            return new RedirectIntent('/');
        }
        
        return $this->identify_handler($handler);
     
    }

    private function identify_handler($handler) {
        if ( is_string($handler) ) {
            return $this->get_controller($handler);
        }

        throw new RouterException('Handler Not Found');
    }

    private function get_controller($handler): array {
        // Controller@Method
        [$class, $method] = explode('@', $handler);

        $class = 'App\\Controllers\\' . $class;

        if ( !class_exists($class) ) {
            throw new RouterException("Class $class Not Found");
        }

        if ( !method_exists($class, $method) ) {
            throw new RouterException("Method $method Not Found in $class");
        }

        return [$class, $method];
    }
}