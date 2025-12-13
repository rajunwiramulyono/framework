<?php

require_once __DIR__ . "/../app/Controllers/HomeController.php";

$this->get("/", 'HomeController@index');