<?php

namespace Src;

use Src\Controller\PersonController;
use Src\Controller\LocationsController;
use Src\Controller\SnacksController;
use Src\Controller\BurgerController;
use Src\Controller\OrdersController;
use Src\Controller\NotifactionController;
class Route
{
    public function __construct($dbConnector)
    {
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: OPTIONS, GET, POST, PUT, DELETE");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $url = explode('/', trim($url, '/'));

        $requestMethod = $_SERVER['REQUEST_METHOD'];

        $route = $_GET['route'] ?? ($url[0] ?? null);
        $id = isset($_GET['id'])
            ? (int) $_GET['id']
            : (isset($url[1]) ? (int) $url[1] : null);

        // Method Override
        if ($requestMethod === 'POST' && isset($_POST['_method'])) {
            $requestMethod = strtoupper($_POST['_method']);
        }

        // Routes
        $routes = [
            'person' => PersonController::class,
            'locations' => LocationsController::class,
            'snaks' => SnacksController::class,
            'burgers' => BurgerController::class,
            'orders' => OrdersController::class,
            'Notifaction' => NotifactionController::class
        ];

        if (!isset($routes[$route])) {
            http_response_code(404);

            echo json_encode([
                'message' => 'Route not found'
            ]);

            exit();
        }

        $controllerClass = $routes[$route];

        $controller = new $controllerClass(
            $dbConnector,
            $requestMethod,
            $id
        );

        $controller->processRequest();
    }
}