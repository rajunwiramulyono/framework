<?php

namespace Core;

class View {
    public static function render($file, $data) {
        extract($data);

        $file = __DIR__ . "/../app/Views/" . $file . ".php";

        if ( !file_exists($file) ) {
            die("File Not Found");
        }

        ob_start();
        include $file;
        return ob_get_clean();
    }

}