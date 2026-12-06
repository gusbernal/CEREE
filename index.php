<?php
// index.php - Punto de entrada principal
session_start();
require_once 'Config/conexion.php';
require_once 'Controllers/LoginController.php';

// Crear instancia del controlador
$loginController = new LoginController($conexion);

// Verificar si hay una acción específica
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'login':
            $loginController->procesarLogin();
            break;
        case 'logout':
            $loginController->logout();
            break;
        default:
            $loginController->mostrarLogin();
            break;
    }
} else {
    // Procesar login si es POST, sino mostrar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $loginController->procesarLogin();
    } else {
        $loginController->mostrarLogin();
    }
}
?>