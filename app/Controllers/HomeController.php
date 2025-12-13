<?php

namespace App\Controllers;

use Core\Controller;

class HomeController extends Controller {
    public function index() {
        return parent::view('home', ['title' => 'Home Page']);
    }
}