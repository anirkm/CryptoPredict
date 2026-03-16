<?php
namespace Core;

class Router
{
    private $routes;

    public function __construct()
    {
        $this->routes = require __DIR__ . '/routes.php';
    }

    public function route()
    {
        $url = $_SERVER['REQUEST_URI'];
        $url = strtok($url, '?');

        foreach ($this->routes as $route => $info) {
            $pattern = "#^" . $route . "$#";

            if (preg_match($pattern, $url, $matches)) {
                if (isset($info['middleware'])) {
                    switch ($info['middleware']) {
                        case 'admin':
                            $middleware = new AdminMiddleware();
                            break;
                        case 'user':
                            $middleware = new UserMiddleware();
                            break;
                    }
                    if (isset($middleware)) {
                        $middleware->handle();
                    }
                }

                // Chargement et instanciation du contrôleur
                $controllerName = $info['controller'];
                $action = $info['action'];
                require_once __DIR__ . '/../Controllers/' . $controllerName . '.php';
                $controllerClass = 'Controllers\\' . $controllerName;
                $controller = new $controllerClass();

                array_shift($matches);

                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        http_response_code(404);
        require_once __DIR__ . '/../Views/404.php';
    }
}