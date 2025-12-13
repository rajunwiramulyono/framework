<?php

use Core\App;
use App\Controllers\HomeController;

App::$router->get("/", [HomeController::class, 'index']);