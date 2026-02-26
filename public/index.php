<?php
// AJOUTEZ CES LIGNES AU DÉBUT
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// require_once '../config/config.php';
// ... reste du code
require_once '../config/config.php';

// Autoloader amélioré
spl_autoload_register(function($className){
    // Liste des dossiers où chercher les classes
    $paths = [
        '../app/core/',
        '../app/models/',
        '../app/managers/',
        '../app/controllers/'
    ];

    foreach($paths as $path){
        $file = $path . $className . '.php';
        if(file_exists($file)){
            require_once $file;
            return; // Arrête la recherche dès qu'on trouve le fichier
        }
    }
});

// Initialiser le Router
$init = new Router();