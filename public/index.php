<?php
// index.php

// Defina o modo aqui: 'api' ou 'web'
define("APP_MODE", "web"); // ou "web"

// Inclui os arquivos necessários
require_once '../src/routes/routes.php';
require_once '/home/wagner/Documentos/PHP/ette/src/controllers/HomeController.php';
require_once '/home/wagner/Documentos/PHP/ette/src/controllers/PageController.php';
require_once "../src/api/application.php";

$uri = strtok($_SERVER['REQUEST_URI'], '?');
$method = $_SERVER['REQUEST_METHOD'];

if (APP_MODE === "api") {
    // Inicia a API
    $app = new Application();
    $app->start();

} else {
    // Modo Web MVC
    if (isset($routes[$method][$uri])) {
        $action = $routes[$method][$uri]; // Ex: 'HomeController@index'
        [$controllerName, $methodName] = explode('@', $action);

        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $methodName)) {
                $controller->$methodName();
            } else {
                http_response_code(500);
                echo "Método {$methodName} não encontrado no controller.";
            }
        } else {
            http_response_code(500);
            echo "Controller {$controllerName} não encontrado.";
        }
    } else {
        http_response_code(404);
        echo "Página não encontrada";
    }
}

