<?php
/**
 * Lista de Temas de una Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';
require_once __DIR__ . '/../../src/controllers/TemaController.php';

requerirRol('docente');

$idClase = $_GET['clase'] ?? null;

if (!$idClase) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$claseController = new ClaseController();
$temaController = new TemaController();

// Verificar propiedad
if (!$claseController->esPropietario($idClase)) {
    setMensaje('error', 'No tienes acceso a esta clase');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$clase = $claseController->obtenerClase($idClase);
$temas = $temaController->obtenerTemas($idClase);

$titulo = 'Temas - ' . $clase['nombre'];
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Temas de la Clase</h2>
                <p style="color: var(--color-texto-claro);"><?php echo htmlspecialchars($clase['nombre']); ?></p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="/alerta halcon/alerta halcon/public/docente/tema_crear.php?clase=<?php echo $idClase; ?>" class="btn btn-primario">+ Nuevo Tema</a>
                <a href="/alerta halcon/alerta halcon/public/docente/clase_ver.php?id=<?php echo $idClase; ?>" class="btn btn-secundario">← Volver</a>
            </div>
        </div>
        
        <?php if (empty($temas)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No hay temas creados. ¡Crea el primer tema de la clase!
        </p>
        <?php else: ?>
        <div class="temas-lista">
            <?php foreach ($temas as $index => $tema): ?>
            <div class="tema-item" style="padding: 1.25rem; border-bottom: 1px solid var(--color-borde);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h3 style="margin-bottom: 0.25rem;">
                            <span style="color: var(--color-texto-claro);"><?php echo $index + 1; ?>.</span>
                            <?php echo htmlspecialchars($tema['titulo']); ?>
                        </h3>
                        <?php if ($tema['descripcion']): ?>
                        <p style="color: var(--color-texto-claro); font-size: 0.875rem; margin-top: 0.5rem;">
                            <?php echo htmlspecialchars($tema['descripcion']); ?>
                        </p>
                        <?php endif; ?>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">
                            <strong><?php echo $tema['total_tareas']; ?></strong> tarea(s)
                        </p>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="/alerta halcon/alerta halcon/public/docente/tareas.php?tema=<?php echo $tema['id_tema']; ?>" class="btn btn-sm btn-primario">Ver Tareas</a>
                        <a href="/alerta halcon/alerta halcon/public/docente/tema_editar.php?id=<?php echo $tema['id_tema']; ?>" class="btn btn-sm btn-secundario">Editar</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
