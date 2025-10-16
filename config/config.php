<?php
// filepath: c:\xampp\htdocs\sistema-optometria\config\config.php

// Manejo de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuración de CORS para permitir peticiones desde Angular
header('Access-Control-Allow-Origin: http://localhost:4200'); // Cambia el puerto si tu Angular corre en otro
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Constantes globales
define('APP_NAME', 'Sistema Optometría Comunitaria');
define('APP_VERSION', '1.0.0');

?>
