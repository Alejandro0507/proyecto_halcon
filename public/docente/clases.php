<?php
/**
 * Lista de Clases del Docente - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';

requerirRol('docente');

$controller = new ClaseController();
$clases = $controller->misClases();

$titulo = 'Mis Clases - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Mis Clases</h2>
            <a href="/alerta halcon/alerta halcon/public/docente/clase_crear.php" class="btn btn-primario">+ Nueva Clase</a>
        </div>
        
        <?php if (empty($clases)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No tienes clases creadas. ¡Crea tu primera clase!
        </p>
        <?php else: ?>
        <div class="clases-grid" style="padding: 1rem 0;">
            <?php foreach ($clases as $clase): ?>
            <div class="clase-card">
                <div class="clase-card-header">
                    <h3><?php echo htmlspecialchars($clase['nombre']); ?></h3>
                    <p>Periodo: <?php echo htmlspecialchars($clase['periodo']); ?></p>
                </div>
                <div class="clase-card-body">
                    <p style="color: var(--color-texto-claro); font-size: 0.875rem;">
                        <?php echo htmlspecialchars($clase['descripcion'] ?: 'Sin descripción'); ?>
                    </p>
                    <p style="margin-top: 0.5rem;">
                        <strong><?php echo $clase['total_alumnos']; ?></strong> alumno(s) inscrito(s)
                    </p>
                </div>
                <div class="clase-card-footer">
                    <a href="/alerta halcon/alerta halcon/public/docente/clase_ver.php?id=<?php echo $clase['id_clase']; ?>" class="btn btn-sm btn-primario">Ver Clase</a>
                    <a href="/alerta halcon/alerta halcon/public/docente/clase_editar.php?id=<?php echo $clase['id_clase']; ?>" class="btn btn-sm btn-secundario">Editar</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
