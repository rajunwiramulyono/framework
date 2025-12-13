<?php

namespace Core;

class BaseException extends \Exception {
    protected $message;

    public function __construct($message) {
        $this->message = $message;
    }

    public function handle() {
        
    }
}