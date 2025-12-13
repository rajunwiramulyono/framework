<?php

namespace App\Exceptions;

use Core\BaseException;

class ControllerException extends BaseException {
    public function handle() {
        echo $this->message;
    }
}