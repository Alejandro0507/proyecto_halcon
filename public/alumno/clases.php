<?php
/**
 * Clases del Alumno - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/models/Clase.php';

requerirRol('alumno');

$claseModel = new Clase();
$misClases = $claseModel->obtenerClasesAlumno(getUsuarioId());

$titulo = 'Mis Clases - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Mis Clases</h2>
            <a href="/alerta halcon/alerta halcon/public/alumno/dashboard.php" class="btn btn-secundario">← Dashboard</a>
        </div>
        
        <?php if (empty($misClases)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No estás inscrito en ninguna clase. Contacta a tu docente para que te agregue.
        </p>
        <?php else: ?>
        <div class="clases-grid" style="padding: 1rem 0;">
            <?php foreach ($misClases as $clase): ?>
            <div class="clase-card">
                <div class="clase-card-header">
                    <h3><?php echo htmlspecialchars($clase['nombre']); ?></h3>
                    <p>Periodo: <?php echo htmlspecialchars($clase['periodo']); ?></p>
                </div>
                <div class="clase-card-body">
                    <p style="color: var(--color-texto-claro); font-size: 0.875rem;">
                        <strong>Docente:</strong> <?php echo htmlspecialchars($clase['docente_nombre'] . ' ' . $clase['docente_apellidos']); ?>
                    </p>
                    <?php if ($clase['descripcion']): ?>
                    <p style="color: var(--color-texto-claro); font-size: 0.875rem; margin-top: 0.5rem;">
                        <?php echo htmlspecialchars(substr($clase['descripcion'], 0, 100)); ?>
                        <?php if (strlen($clase['descripcion']) > 100) echo '...'; ?>
                    </p>
                    <?php endif; ?>
                </div>
                <div class="clase-card-footer">
                    <a href="/alerta halcon/alerta halcon/public/alumno/clase_ver.php?id=<?php echo $clase['id_clase']; ?>" class="btn btn-sm btn-primario">Entrar</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
