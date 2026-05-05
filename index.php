<?php

//Demo

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/app/config/app.php';
require_once __DIR__ . '/Autoload.php';

use app\controllers\UserController;

new UserController();

require_once __DIR__ . '/app/App.php';

use app\App;

$app = new App();
$app->run();
