<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'ProductController';
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'list';
$params = array_slice($url, 2);

$controllerFile = __DIR__ . '/app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die("Controller not found: " . $controllerName);
}

require_once $controllerFile;
if (!class_exists($controllerName)) {
    die("Class not found: " . $controllerName);
}

$controller = new $controllerName();
if (!method_exists($controller, $action)) {
    die("Action not found: " . $action);
}

call_user_func_array([$controller, $action], $params);