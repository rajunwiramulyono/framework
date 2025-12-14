<?php

namespace Core;

use App\Exceptions\ViewException;

class View {
    private $layout = 'main'; 
    private $page = 'home';
    private $data = [];

    public function setpage($page, $data = []) {
        $this->page = $page;
        $this->data = $data;
    }

    public function setlayout($layout) {
        $this->layout = $layout;
    }

    public function render() {
        
        $file_page = __DIR__ . "/../app/Views/page/" . $this->page . ".php";
        $file_layout = __DIR__ . "/../app/Views/layout/" . $this->layout . ".php";
        
        if ( !file_exists($file_page) ) {
            throw new ViewException("File Page $file_page Not Found");
        }
        
        if ( !file_exists($file_layout) ) {
            throw new ViewException("File Layout $file_layout Not Found");
        }
        
        extract($this->data);
        
        ob_start();
        include_once $file_page;
        $lmain = ob_get_clean();

        ob_start();
        include $file_layout;
        return ob_get_clean();
    }

}