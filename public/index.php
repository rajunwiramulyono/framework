<?php

require_once __DIR__ . "/../core/App.php";
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../core/Router.php";
require_once __DIR__ . "/../core/View.php";
require_once __DIR__ . "/../core/Response.php";
require_once __DIR__ . "/../core/Request.php";
require_once __DIR__ . "/../core/BaseException.php";
require_once __DIR__ . "/../core/ResponseBuilder.php";
require_once __DIR__ . "/../core/BaseIntent.php";

require_once __DIR__ . "/../core/Intent/RedirectIntent.php";
require_once __DIR__ . "/../core/Intent/ResponseIntent.php";
require_once __DIR__ . "/../core/Intent/ErrorIntent.php";

require_once __DIR__ . "/../app/Exceptions/ControllerException.php";
require_once __DIR__ . "/../app/Exceptions/RouterException.php";
require_once __DIR__ . "/../app/Exceptions/ViewException.php";

$app = new Core\App();
$app->run();