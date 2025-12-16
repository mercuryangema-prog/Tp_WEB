<?php

session_start();

define('ROOT_PATH', __DIR__ . '/'); 

$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'product'; 
$actionName = isset($_GET['action']) ? $_GET['action'] : 'catalogue'; 

$controllerClass = ucfirst($controllerName) . 'Controller';
$controllerFile = ROOT_PATH . 'app/controllers/' . $controllerClass . '.php'; 

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    $controller = new $controllerClass();
    
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        echo "<h1 style='color: red;'>Erreur 404</h1><p>Action '$actionName' non trouvée.</p>";
    }
} else {
    echo "<h1 style='color: red;'>Erreur 404</h1><p>Contrôleur '$controllerName' non trouvé.</p>";
}
?>