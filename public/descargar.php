<?php
/**
 * Descarga de Archivos - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Controla la descarga segura de archivos
 */

require_once __DIR__ . '/../src/helpers/sesion.php';
require_once __DIR__ . '/../config/database.php';

requerirAutenticacion();

$tipo = $_GET['tipo'] ?? null;
$id = $_GET['id'] ?? null;

if (!$tipo || !$id) {
    die('Parámetros inválidos');
}

$db = getDB();
$archivo = null;

if ($tipo === 'tarea') {
    // Archivo de tarea (material del docente)
    $sql = "SELECT at.*, t.id_tema, te.id_clase, c.id_docente
            FROM archivos_tarea at
            JOIN tareas t ON at.id_tarea = t.id_tarea
            JOIN temas te ON t.id_tema = te.id_tema
            JOIN clases c ON te.id_clase = c.id_clase
            WHERE at.id_archivo = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id]);
    $archivo = $stmt->fetch();
    
    if ($archivo) {
        // Verificar acceso: docente propietario o alumno inscrito
        if (esDocente() && $archivo['id_docente'] == getUsuarioId()) {
            // OK - es el docente
        } elseif (esAlumno()) {
            // Verificar inscripción
            $sql = "SELECT COUNT(*) FROM inscripciones WHERE id_clase = :id_clase AND id_alumno = :id_alumno";
            $stmt = $db->prepare($sql);
            $stmt->execute(['id_clase' => $archivo['id_clase'], 'id_alumno' => getUsuarioId()]);
            if ($stmt->fetchColumn() == 0) {
                die('No tienes acceso a este archivo');
            }
        } else {
            die('No tienes acceso a este archivo');
        }
    }
    
} elseif ($tipo === 'entrega') {
    // Archivo de entrega (trabajo del alumno)
    $sql = "SELECT ae.*, e.id_alumno, e.id_tarea, t.id_tema, te.id_clase, c.id_docente
            FROM archivos_entrega ae
            JOIN entregas e ON ae.id_entrega = e.id_entrega
            JOIN tareas t ON e.id_tarea = t.id_tarea
            JOIN temas te ON t.id_tema = te.id_tema
            JOIN clases c ON te.id_clase = c.id_clase
            WHERE ae.id_archivo = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute(['id' => $id]);
    $archivo = $stmt->fetch();
    
    if ($archivo) {
        // Verificar acceso: docente propietario o alumno que entregó
        if (esDocente() && $archivo['id_docente'] == getUsuarioId()) {
            // OK - es el docente
        } elseif (esAlumno() && $archivo['id_alumno'] == getUsuarioId()) {
            // OK - es el alumno que entregó
        } else {
            die('No tienes acceso a este archivo');
        }
    }
}

if (!$archivo) {
    die('Archivo no encontrado');
}

$rutaCompleta = __DIR__ . '/../' . $archivo['ruta'];

if (!file_exists($rutaCompleta)) {
    die('El archivo no existe en el servidor');
}

// Enviar archivo
header('Content-Type: ' . ($archivo['tipo'] ?: 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . $archivo['nombre_original'] . '"');
header('Content-Length: ' . filesize($rutaCompleta));
header('Cache-Control: no-cache, must-revalidate');

readfile($rutaCompleta);
exit;
