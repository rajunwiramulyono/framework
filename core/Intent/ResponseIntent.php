<?php

namespace Core\Intent;

use Core\BaseIntent;

class ResponseIntent extends BaseIntent {
    public function __construct($content, $status = 200) {
        $this->content = $content;
        $this->status = $status;
    }
}