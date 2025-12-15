<?php
// /public/index.php (Le Routeur)

// 1. Configuration des chemins et Constantes
define('ROOT_PATH', dirname(__DIR__));
define('CONTROLLERS_PATH', ROOT_PATH . '/app/controllers/');

// 2. Détermination du Contrôleur et de l'Action
// Valeurs par défaut
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) : 'Product'; 
$actionName = isset($_GET['action']) ? $_GET['action'] : 'listProducts';

// Ajout du suffixe 'Controller' pour le nom de la classe
$controllerClass = $controllerName . 'Controller';
$controllerFile = CONTROLLERS_PATH . $controllerClass . '.php';

// 3. Routage et Exécution
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    // Vérifie si la classe existe (elle devrait, car on vient de l'inclure)
    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        
        // Vérifie si la méthode (action) existe dans le contrôleur
        if (method_exists($controller, $actionName)) {
            // EXECUTION : Le Contrôleur appelle le Modèle puis la Vue.
            $controller->$actionName(); 
        } else {
            // Action non trouvée (Ex: /index.php?controller=Product&action=inventaire)
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Action non trouvée ({$actionName})</h1>";
        }
    } else {
        // Erreur interne (devrait être rare si le fichier existe)
        header("HTTP/1.0 500 Internal Server Error");
        echo "<h1>500 Erreur interne : Classe {$controllerClass} non définie.</h1>";
    }
} else {
    // Contrôleur non trouvé (Ex: /index.php?controller=Admin)
    header("HTTP/1.0 404 Not Found");
    echo "<h1>404 Contrôleur non trouvé ({$controllerClass})</h1>";
}