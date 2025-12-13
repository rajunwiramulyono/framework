<?php

namespace Core;

use Core\View;

class Controller {
    public function view($file, $data) {
        return View::render($file, $data);
    }
}