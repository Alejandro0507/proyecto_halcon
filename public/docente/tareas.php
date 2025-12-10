<?php
/**
 * Lista de Tareas de un Tema - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/TemaController.php';
require_once __DIR__ . '/../../src/controllers/TareaController.php';

requerirRol('docente');

$idTema = $_GET['tema'] ?? null;

if (!$idTema) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$temaController = new TemaController();
$tareaController = new TareaController();

// Verificar propiedad
if (!$temaController->esPropietario($idTema)) {
    setMensaje('error', 'No tienes acceso a este tema');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$tema = $temaController->obtenerTema($idTema);
$tareas = $tareaController->obtenerTareas($idTema);

$titulo = 'Tareas - ' . $tema['titulo'];
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Tareas del Tema</h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($tema['clase_nombre']); ?> → <?php echo htmlspecialchars($tema['titulo']); ?>
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="/alerta halcon/alerta halcon/public/docente/tarea_crear.php?tema=<?php echo $idTema; ?>" class="btn btn-primario">+ Nueva Tarea</a>
                <a href="/alerta halcon/alerta halcon/public/docente/temas.php?clase=<?php echo $tema['id_clase']; ?>" class="btn btn-secundario">← Volver</a>
            </div>
        </div>
        
        <?php if (empty($tareas)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No hay tareas creadas. ¡Crea la primera tarea del tema!
        </p>
        <?php else: ?>
        <div class="tareas-lista">
            <?php foreach ($tareas as $tarea): ?>
            <div class="tarea-item" style="padding: 1.25rem; border-bottom: 1px solid var(--color-borde);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div style="flex: 1;">
                        <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($tarea['titulo']); ?></h3>
                        
                        <?php if ($tarea['descripcion']): ?>
                        <p style="color: var(--color-texto-claro); font-size: 0.875rem; margin-bottom: 0.5rem;">
                            <?php echo nl2br(htmlspecialchars(substr($tarea['descripcion'], 0, 150))); ?>
                            <?php if (strlen($tarea['descripcion']) > 150) echo '...'; ?>
                        </p>
                        <?php endif; ?>
                        
                        <div style="display: flex; gap: 1rem; font-size: 0.875rem; color: var(--color-texto-claro);">
                            <?php if ($tarea['fecha_limite']): ?>
                            <span>📅 <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_limite'])); ?></span>
                            <?php endif; ?>
                            <span>📎 <?php echo $tarea['total_archivos']; ?> archivo(s)</span>
                            <span>📝 <?php echo $tarea['total_entregas']; ?> entrega(s)</span>
                            <span>⭐ <?php echo $tarea['puntos_max']; ?> pts</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 0.5rem; margin-left: 1rem;">
                        <a href="/alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=<?php echo $tarea['id_tarea']; ?>" class="btn btn-sm btn-primario">Ver</a>
                        <a href="/alerta halcon/alerta halcon/public/docente/tarea_editar.php?id=<?php echo $tarea['id_tarea']; ?>" class="btn btn-sm btn-secundario">Editar</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
