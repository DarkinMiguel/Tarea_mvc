<?php
// public/index.php

$controllerName = strtolower($_GET["controller"] ?? "producto");
$action         = strtolower($_GET["action"] ?? "index");

$controllerMap = [
    "producto" => "ProductoController"
];

if (!isset($controllerMap[$controllerName])) {
    http_response_code(404);
    echo "Controlador no encontrado.";
    exit;
}

require_once __DIR__ . "/../app/controllers/" . $controllerMap[$controllerName] . ".php";

$controllerClass = $controllerMap[$controllerName];
$controller = new $controllerClass();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    echo "Acción no encontrada.";
    exit;
}

$controller->$action();
