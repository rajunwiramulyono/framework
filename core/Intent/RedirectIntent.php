<?php

namespace Core\Intent;

use Core\BaseIntent;

class RedirectIntent extends BaseIntent {
    public function __construct($url, $status = 302) {
        $this->url = $url;
        $this->status = $status;
    }
}