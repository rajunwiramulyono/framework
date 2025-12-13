<?php

namespace Core;

class Request {
    public function method() {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        return $method;
    }
    public function path() {
        $url = $_SERVER['REQUEST_URI'] ?? '/';
        return parse_url($url, PHP_URL_PATH);
    }
}