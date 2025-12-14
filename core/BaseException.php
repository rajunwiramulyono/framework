<?php

namespace Core;

use Core\Intent\ErrorIntent;
use Core\Intent\ResponseIntent;

class BaseException extends \Exception {
    protected $message;
    protected $status;

    public function __construct($message, $status = 500) {
        $this->message = $message;
        $this->status = $status;
    }

    public function handle() {
        return new ErrorIntent($this->message, $this->status);
    }
}