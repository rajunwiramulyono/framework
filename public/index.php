<?php

require_once __DIR__ . "/../core/App.php";
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../core/Router.php";
require_once __DIR__ . "/../core/View.php";
require_once __DIR__ . "/../core/Response.php";
require_once __DIR__ . "/../core/Request.php";
require_once __DIR__ . "/../core/BaseException.php";

require_once __DIR__ . "/../app/Exceptions/ControllerException.php";

$app = new Core\App();
$app->run();