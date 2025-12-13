<?php

namespace Core;

use Closure;
use App\Exceptions\ControllerException;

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
    
    public function process(): Response {
        $method = $this->request->method();
        $path = $this->request->path();

        $handler = $this->routes[$method][$path] ?? false;

        if ( !$handler ) {
            return new Response('Page Not Found', 404);
        }

        $response = $this->identify_handler($handler);

        return $this->normalize_response($response);        
    }

    private function identify_handler($handler): string {
        if ( $handler instanceof Closure ) {
            return $handler();
        }
        if ( is_string($handler) ) {
            return $this->run_controller($handler);
        }

        throw new ControllerException('Handler Not Found');
    }

    private function run_controller($handler): string {
        // Controller@Method
        [$class, $method] = explode('@', $handler);

        $class = 'App\\Controllers\\' . $class;

        if ( !class_exists($class) ) {
            throw new ControllerException("Class $class Not Found");
        }

        if ( !method_exists($class, $method) ) {
            throw new ControllerException("Method $method Not Found in $class");
        }

        $instance = new $class;

        return $instance->$method();
    }


    private function normalize_response($response): Response {
        if ( $response instanceof Response ) {
            return $response;
        }

        return new Response($response);
    }

}