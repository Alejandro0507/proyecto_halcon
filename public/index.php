<?php
/**
 * Página Principal - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Redirige según el estado de autenticación
 */

require_once __DIR__ . '/../src/helpers/sesion.php';

// Si está autenticado, redirigir según rol
if (estaAutenticado()) {
    if (esDocente()) {
        header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    } else {
        header('Location: /alerta halcon/alerta halcon/public/alumno/dashboard.php');
    }
    exit;
}

// Si no está autenticado, redirigir al login
header('Location: /alerta halcon/alerta halcon/public/login.php');
exit;
