<?php

require_once __DIR__ . "/../core/App.php";
require_once __DIR__ . "/../core/Controller.php";
require_once __DIR__ . "/../core/Router.php";
require_once __DIR__ . "/../core/View.php";

require_once __DIR__ . "/../app/Controllers/HomeController.php";

$app = new Core\App();

include __DIR__ . "/../routes/web.php";

$app->run();