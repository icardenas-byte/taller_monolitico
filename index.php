<?php

require_once 'config/database.php';

// Obtener la URL
$url = isset($_GET['url']) ? $_GET['url'] : 'home';
$url = rtrim($url, '/');
$url = explode('/', $url);

$controller = isset($url[0]) ? ucfirst($url[0]) . 'Controller' : 'HomeController';
$method = isset($url[1]) ? $url[1] : 'index';

$controllerFile = 'app/controllers/' . $controller . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerInstance = new $controller();
    if (method_exists($controllerInstance, $method)) {
        $controllerInstance->$method();
    } else {
        echo "Método no encontrado";
    }
} else {
    // Página de inicio por defecto
    require_once 'app/views/home.php';
}