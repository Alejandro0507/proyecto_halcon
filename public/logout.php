<?php
/**
 * Procesador de Logout - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../src/controllers/AuthController.php';

$auth = new AuthController();
$auth->logout();

// Redirigir al login
header('Location: /alerta halcon/alerta halcon/public/login.php');
exit;
