<?php
require __DIR__ . '/../src/config.php';
require RACINE . '/src/db.php';
require RACINE . '/src/helpers.php';
require RACINE . '/src/actions.php';
require RACINE . '/src/router.php';


session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$routes = require RACINE . '/src/routes.php';
repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
