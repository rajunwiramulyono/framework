<?php

namespace Core;

class Router {
    private $routes = [];

    public function get($path, $handler) {
        $this->routes['GET'][$path] = $handler;
    }
    public function post($path, $handler) {
        $routes['POST'][$path] = $handler;
    }
    
    public function resolve() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = $_SERVER['REQUEST_URI'];

        $handler = $this->routes[$method][$path] ?? false;

        if ( !$handler ) {
            http_response_code(404);
            die("Page Not Found");
        }

        if ( is_array($handler) ) {
            $controller = new $handler[0]();
            return call_user_func([$controller, $handler[1]]);
        }

        return call_user_func($handler);
    }

}