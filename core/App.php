<?php

namespace Core;

use Throwable;

class App {
    public function run() {
        try {
            $request = new Request;
    
            $router = new Router($request);
    
            $response = $router->process();
    
            $response->send();
        } catch (BaseException $e) {
            $e->handle();
        }
    }
}