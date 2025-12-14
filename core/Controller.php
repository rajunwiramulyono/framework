<?php

namespace Core;

use Core\View;

abstract class Controller {
    protected View $view;

    public function __construct($view) {
        $this->view = $view;
    }

    public function get_view($file, $data = [], $layout = null) {
        $this->view->setpage($file, $data);
        $layout ? $this->view->setlayout($layout) : null;
        return $this->view->render();
    }
}