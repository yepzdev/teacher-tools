<?php

require_once __DIR__ . '/app/controllers/HomeController.php';
require_once __DIR__ . '/app/controllers/AuthController.php';

// Rutas simples tipo array
$routes = [
    '' => ['HomeController', 'index'],
    'home' => ['HomeController', 'index'],
    'login' => ['AuthController', 'login'],
    'logout' => ['AuthController', 'logout']
];

$request = trim($_GET['url'] ?? '', '/');

if (array_key_exists($request, $routes)) {
    [$controllerName, $method] = $routes[$request];
    $controller = new $controllerName();
    $controller->$method();
} else {
    http_response_code(404);
    echo "Página no encontrada";
}
