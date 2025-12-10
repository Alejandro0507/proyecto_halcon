<?php
/**
 * Procesador de Registro - Alerta Halcón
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

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    $resultado = $auth->registro($_POST);
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/login.php');
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

// Mostrar vista
require_once __DIR__ . '/../views/auth/registro.php';
