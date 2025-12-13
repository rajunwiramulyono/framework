<?php

namespace Core;

class App {
    public static Router $router;
    
    public function __construct() {
        self::$router = new Router();
    }

    public function run() {
        echo self::$router->resolve();
    }
}