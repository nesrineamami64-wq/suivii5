<?php
ini_set("display_errors", 1);
error_reporting(E_ALL);

$controller = $_GET['controller'] ?? 'dechet';
$action     = $_GET['action'] ?? 'list';

$controller = ucfirst(strtolower($controller)) . "Controller";
$controllerPath = __DIR__ . '/../controller/' . $controller . '.php';



if (!file_exists($controllerPath)) {
    die("Controller introuvable : $controllerPath");
}

require_once $controllerPath;

$obj = new $controller();

if (!method_exists($obj, $action)) {
    die("Action introuvable : $action");
}

$obj->$action();
