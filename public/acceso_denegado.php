<?php
/**
 * Página de Acceso Denegado - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../src/helpers/sesion.php';
$titulo = 'Acceso Denegado - Alerta Halcón';
require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="container">
    <div class="error-page">
        <span class="error-icon">🚫</span>
        <h1>Acceso Denegado</h1>
        <p>No tienes permisos para acceder a esta página.</p>
        <a href="/alerta halcon/alerta halcon/public/" class="btn btn-primario">Volver al Inicio</a>
    </div>
</div>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
