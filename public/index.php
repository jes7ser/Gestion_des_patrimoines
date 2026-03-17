<?php
// public/index.php

require_once '../app/Config/config.php';
require_once '../app/Core/Connexion.php';
require_once '../app/Core/Model.php';
require_once '../app/Core/functions.php';

// Autoloader for Controllers and Models
spl_autoload_register(function ($class_name) {
    $paths = [
        '../app/Controllers/',
        '../app/Models/',
        '../app/Core/'
    ];
    
    foreach ($paths as $path) {
        $file = $path . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Simple Router
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Route Dispatcher
$router = new Router();
$router->dispatch($page, $action);
?>
