<?php

namespace App\Controllers;

use Core\Controller;
use Core\Intent\ResponseIntent;

class HomeController extends Controller {
    public function Index() {
        $content = $this->get_view('home', ['title' => 'Home Page']);
        return new ResponseIntent($content);
    }
}