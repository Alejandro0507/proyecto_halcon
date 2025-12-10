<?php
/**
 * Header Layout - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */
require_once __DIR__ . '/../../src/helpers/sesion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo ?? 'Alerta Halcón'; ?></title>
    <link rel="stylesheet" href="/alerta halcon/alerta halcon/public/css/styles.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <a href="/alerta halcon/alerta halcon/public/" class="logo">
                <span class="logo-icon">🦅</span>
                <span class="logo-text">Alerta Halcón</span>
            </a>
            
            <?php if (estaAutenticado()): ?>
            <nav class="nav">
                <?php if (esDocente()): ?>
                    <a href="/alerta halcon/alerta halcon/public/docente/clases.php" class="nav-link">Mis Clases</a>
                <?php else: ?>
                    <a href="/alerta halcon/alerta halcon/public/alumno/dashboard.php" class="nav-link">Dashboard</a>
                    <a href="/alerta halcon/alerta halcon/public/alumno/clases.php" class="nav-link">Mis Clases</a>
                <?php endif; ?>
            </nav>
            
            <div class="user-menu">
                <span class="user-name"><?php echo getUsuarioNombre(); ?></span>
                <span class="user-rol">(<?php echo ucfirst(getUsuarioRol()); ?>)</span>
                <a href="/alerta halcon/alerta halcon/public/logout.php" class="btn btn-logout">Cerrar Sesión</a>
            </div>
            <?php endif; ?>
        </div>
    </header>
    
    <main class="main-content">
        <?php 
        $mensaje = getMensaje();
        if ($mensaje): 
        ?>
        <div class="alerta alerta-<?php echo $mensaje['tipo']; ?>">
            <?php echo $mensaje['texto']; ?>
        </div>
        <?php endif; ?>
