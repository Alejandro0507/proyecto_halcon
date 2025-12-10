<?php
/**
 * Procesador de Login - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../src/controllers/AuthController.php';
require_once __DIR__ . '/../src/helpers/sesion.php';

// Si ya está autenticado, redirigir
if (estaAutenticado()) {
    header('Location: /alerta halcon/alerta halcon/public/');
    exit;
}

$error = null;
$exito = null;

// Verificar si hay mensaje de registro exitoso
$mensaje = getMensaje();
if ($mensaje && $mensaje['tipo'] === 'exito') {
    $exito = $mensaje['texto'];
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $resultado = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
    
    if ($resultado['exito']) {
        // Redirigir según rol
        if ($resultado['rol'] === 'docente') {
            header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
        } else {
            header('Location: /alerta halcon/alerta halcon/public/alumno/dashboard.php');
        }
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

// Mostrar vista
require_once __DIR__ . '/../views/auth/login.php';
