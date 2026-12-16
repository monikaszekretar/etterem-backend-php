<?php

namespace App\Routes;

use App\Views\View;

use App\Controllers\DishController;
use App\Controllers\DishTypeController;
use App\Controllers\HomeController;

use FastRoute\Dispatcher;
use FastRoute\RouteCollector;
use function FastRoute\simpleDispatcher;

class Router {

    public function __construct() {

        $dispatcher = simpleDispatcher(function(RouteCollector $r) {

            $r->addRoute('GET', '/', [HomeController::class, 'index']);
            $r->addRoute('GET', '/admin/uj-etel', [DishController::class, 'index']);
            $r->addRoute('GET', '/admin/uj-etel-tipus', [DishTypeController::class, 'index']);
            $r->addRoute('POST', '/dishes', [DishController::class, 'store']);
            $r->addRoute('POST', '/dishTypes', [DishTypeController::class, 'store']);
            $r->addRoute('GET', '/admin/etelek', [DishController::class, 'edit']);
            $r->addRoute('GET', '/admin/etel-tipusok', [DishTypeController::class, 'edit']);
            $r->addRoute('POST', '/dishes/edit', [DishController::class, 'update']);
            $r->addRoute('POST', '/dishTypes/edit', [DishTypeController::class, 'update']);
            $r->addRoute('POST', '/dishes/delete', [DishController::class, 'destroy']);
            $r->addRoute('POST', '/dishTypes/delete', [DishTypeController::class, 'destroy']);

        });

        $httpMethod = $_SERVER['REQUEST_METHOD'];
        $uri = $_SERVER['REQUEST_URI'];

        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        $uri = rawurldecode($uri);

        $routeInfo = $dispatcher->dispatch($httpMethod, $uri);
        switch ($routeInfo[0]) {
            case Dispatcher::NOT_FOUND:
                header("HTTP/1.0 404 Not Found");
                echo "404 - Az oldal nem található";
                break;
            case Dispatcher::METHOD_NOT_ALLOWED:
                $allowedMethods = $routeInfo[1];
                break;
            case Dispatcher::FOUND:
                $handler = $routeInfo[1];
                $vars = $routeInfo[2];
                $handler(...$vars);
                break;
        }

    }

}

?>