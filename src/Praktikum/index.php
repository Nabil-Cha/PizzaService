<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . "/App/Core/Router.php";
require_once __DIR__ . "/App/Core/DebugHelper.php";

$router = new Router();
$route = $router->getRoute();

if ($route["resource"] !== null || $route["parameter"] !== null) {
    http_response_code(404);
    echo "<h1>404 - Seite nicht gefunden</h1>";
    exit;
}

switch ($route["base"]) {

    case "":
    case "order":
        require_once __DIR__ . "/App/Controller/OrderController.php";
        $controller = new OrderController();
        break;

    case "baker":
        require_once __DIR__ . "/App/Controller/BakerController.php";
        $controller = new BakerController();
        break;

    case "driver":
        require_once __DIR__ . "/App/Controller/DriverController.php";
        $controller = new DriverController();
        break;

    case "customer":
        require_once __DIR__ . "/App/Controller/CustomerController.php";
        $controller = new CustomerController();
        break;

    default:
        http_response_code(404);
        echo "<h1>404 - Seite nicht gefunden</h1>";
        exit;
}

try {
    $controller->handleRequest();
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo "<h1>Ein interner Fehler ist aufgetreten.</h1>";
}
