<?php

namespace Core\Intent;

use Core\BaseIntent;

class ErrorIntent extends BaseIntent {
    public function __construct($content, $status) {
        $this->content = $content;
        $this->status = $status;
    }
}