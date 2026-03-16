<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/Core/Router.php';

set_exception_handler(function ($e) {
    echo $e;
    http_response_code(500); 
    require_once __DIR__ . '/../src/Views/500.php';
});

use Core\Router;

$router = new Router();
$router->route();
