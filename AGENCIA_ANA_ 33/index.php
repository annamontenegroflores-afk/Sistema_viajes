<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


header("Access-Control-Allow-Origin: *");
require_once 'model/conexion.php';

$controller = 'cliente';
// Verificar si la solicitud es de Flutter (se puede distinguir por el Content-Type o por un parámetro especial)

if (!isset($_REQUEST['c'])) {
    // Redirigir al dashboard por defecto
    header('Location: index.php?c=dashboard&a=Index');
    exit;
} else {
    // Obtiene el controlador y la acción a cargar
    $controller = strtolower($_REQUEST['c']);
    $accion = isset($_REQUEST['a']) ? $_REQUEST['a'] : 'Index';    

    if ($controller === 'dashboard') {
        require_once 'view/header.php';
        require_once 'view/dashboard.php';
        require_once 'view/footer.php';
    } else {
        require_once "controller/$controller.controller.php";
        
        $controller = str_replace(' ', '', ucwords(str_replace('_', ' ', $controller))) . 'Controller';
        $controller = new $controller;    
        
        call_user_func(array($controller, $accion));
    }
}
?>