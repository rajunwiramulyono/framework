<?php

namespace Core;

use Core\Intent\RedirectIntent;

class App {
    private function show(BaseIntent $output) {
        $response = (new ResponseBuilder($output))->get_response();

        $response->send();
        exit;
    }

    public function run() {
        $request = new Request;
        $view = new View;
        $router = new Router($request);
        $output = null;

        try {

            // [$controller, $method] = $router->routing();
            $routed = $router->routing();

            if ( $routed instanceof RedirectIntent ) {
                $this->show($routed);
            }
    
            [$controller, $method] = $routed;

            $controller = new $controller($view);

            $output = $controller->$method();

        } catch (BaseException $e) {
            $output = $e->handle();
        }
        $this->show($output);
    }
}