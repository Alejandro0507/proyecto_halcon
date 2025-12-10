<?php
/**
 * Helper de Sesiones - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Funciones para manejo de sesiones y autenticación
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Iniciar sesión de usuario
 */
function iniciarSesion($usuario) {
    $_SESSION['usuario_id'] = $usuario['id_usuario'];
    $_SESSION['usuario_email'] = $usuario['email'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'];
    $_SESSION['usuario_apellidos'] = $usuario['apellidos'];
    $_SESSION['usuario_rol'] = $usuario['rol'];
    $_SESSION['login_time'] = time();
}

/**
 * Cerrar sesión
 */
function cerrarSesion() {
    session_unset();
    session_destroy();
}

/**
 * Verificar si el usuario está autenticado
 */
function estaAutenticado() {
    return isset($_SESSION['usuario_id']);
}

/**
 * Obtener ID del usuario actual
 */
function getUsuarioId() {
    return $_SESSION['usuario_id'] ?? null;
}

/**
 * Obtener rol del usuario actual
 */
function getUsuarioRol() {
    return $_SESSION['usuario_rol'] ?? null;
}

/**
 * Obtener nombre completo del usuario actual
 */
function getUsuarioNombre() {
    if (isset($_SESSION['usuario_nombre']) && isset($_SESSION['usuario_apellidos'])) {
        return $_SESSION['usuario_nombre'] . ' ' . $_SESSION['usuario_apellidos'];
    }
    return null;
}

/**
 * Verificar si el usuario es docente
 */
function esDocente() {
    return getUsuarioRol() === 'docente';
}

/**
 * Verificar si el usuario es alumno
 */
function esAlumno() {
    return getUsuarioRol() === 'alumno';
}

/**
 * Requerir autenticación - redirige al login si no está autenticado
 */
function requerirAutenticacion() {
    if (!estaAutenticado()) {
        header('Location: /alerta halcon/alerta halcon/public/login.php');
        exit;
    }
}

/**
 * Requerir rol específico
 */
function requerirRol($rol) {
    requerirAutenticacion();
    if (getUsuarioRol() !== $rol) {
        header('Location: /alerta halcon/alerta halcon/public/acceso_denegado.php');
        exit;
    }
}

/**
 * Establecer mensaje flash (para mostrar después de redirección)
 */
function setMensaje($tipo, $texto) {
    $_SESSION['mensaje'] = [
        'tipo' => $tipo,
        'texto' => $texto
    ];
}

/**
 * Obtener y limpiar mensaje flash
 */
function getMensaje() {
    if (isset($_SESSION['mensaje'])) {
        $mensaje = $_SESSION['mensaje'];
        unset($_SESSION['mensaje']);
        return $mensaje;
    }
    return null;
}

/**
 * Verificar si hay mensaje pendiente
 */
function hayMensaje() {
    return isset($_SESSION['mensaje']);
}
