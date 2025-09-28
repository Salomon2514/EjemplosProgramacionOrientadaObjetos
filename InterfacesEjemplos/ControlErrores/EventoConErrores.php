<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'ControlErrores.php';  // <-- sube una carpeta para incluir el archivo


$logger = new ControlErrores();

// Simulación de un evento de login fallido
$logger->registrarEvento(
    "WARNING",
    "juan.perez@example.com",
    "fallido",
    "Intento de inicio de sesión con contraseña incorrecta"
);

// Simulación de un error crítico del sistema
$logger->registrarEvento(
    "CRITICAL",
    "sistema",
    "fallido",
    "No se pudo conectar a la base de datos"
);