<?php
/**
 * Remover Alumno de Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';

requerirRol('docente');

$idClase = $_GET['clase'] ?? null;
$idAlumno = $_GET['alumno'] ?? null;

if (!$idClase || !$idAlumno) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$controller = new ClaseController();

// Verificar propiedad
if (!$controller->esPropietario($idClase)) {
    setMensaje('error', 'No tienes acceso a esta clase');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$resultado = $controller->removerAlumno($idClase, $idAlumno);

if ($resultado['exito']) {
    setMensaje('exito', $resultado['mensaje']);
} else {
    setMensaje('error', $resultado['mensaje']);
}

header('Location: /alerta halcon/alerta halcon/public/docente/clase_ver.php?id=' . $idClase);
exit;
