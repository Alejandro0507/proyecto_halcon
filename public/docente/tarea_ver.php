<?php
/**
 * Ver Tarea - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/TareaController.php';

requerirRol('docente');

$idTarea = $_GET['id'] ?? null;

if (!$idTarea) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$controller = new TareaController();

// Verificar propiedad
if (!$controller->esPropietario($idTarea)) {
    setMensaje('error', 'No tienes acceso a esta tarea');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$tarea = $controller->obtenerTarea($idTarea);
$archivos = $controller->obtenerArchivos($idTarea);

if (!$tarea) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

// Procesar subida de archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo'])) {
    $resultado = $controller->subirArchivo($idTarea, $_FILES['archivo']);
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
    } else {
        setMensaje('error', $resultado['mensaje']);
    }
    header('Location: /alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=' . $idTarea);
    exit;
}

// Procesar eliminación de archivo
if (isset($_GET['eliminar_archivo'])) {
    $resultado = $controller->eliminarArchivo($_GET['eliminar_archivo'], $idTarea);
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
    } else {
        setMensaje('error', $resultado['mensaje']);
    }
    header('Location: /alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=' . $idTarea);
    exit;
}

$titulo = $tarea['titulo'] . ' - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <!-- Información de la tarea -->
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title"><?php echo htmlspecialchars($tarea['titulo']); ?></h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($tarea['clase_nombre']); ?> → <?php echo htmlspecialchars($tarea['tema_titulo']); ?>
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="/alerta halcon/alerta halcon/public/docente/tarea_editar.php?id=<?php echo $idTarea; ?>" class="btn btn-secundario">Editar</a>
                <a href="/alerta halcon/alerta halcon/public/docente/entregas.php?tarea=<?php echo $idTarea; ?>" class="btn btn-primario">Ver Entregas</a>
            </div>
        </div>
        
        <div style="padding: 1rem 0;">
            <?php if ($tarea['descripcion']): ?>
            <div style="margin-bottom: 1rem;">
                <h4 style="margin-bottom: 0.5rem;">Instrucciones:</h4>
                <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($tarea['descripcion']); ?></p>
            </div>
            <?php endif; ?>
            
            <div style="display: flex; gap: 2rem; color: var(--color-texto-claro); font-size: 0.875rem;">
                <?php if ($tarea['fecha_limite']): ?>
                <span>📅 <strong>Fecha límite:</strong> <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_limite'])); ?></span>
                <?php endif; ?>
                <span>⭐ <strong>Puntos:</strong> <?php echo $tarea['puntos_max']; ?></span>
            </div>
        </div>
    </div>
    
    <!-- Archivos adjuntos -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h3 class="card-title">Material Adjunto (<?php echo count($archivos); ?>/5)</h3>
        </div>
        
        <?php if (count($archivos) < 5): ?>
        <form method="POST" enctype="multipart/form-data" style="padding: 1rem; background: var(--color-fondo); border-radius: var(--radio-borde); margin-bottom: 1rem;">
            <div style="display: flex; gap: 1rem; align-items: center;">
                <input type="file" name="archivo" required style="flex: 1;">
                <button type="submit" class="btn btn-primario btn-sm">Subir Archivo</button>
            </div>
            <p style="font-size: 0.75rem; color: var(--color-texto-claro); margin-top: 0.5rem;">
                Máximo 10MB. Formatos: PDF, DOC, DOCX, TXT, JPG, PNG, ZIP, RAR, XLS, XLSX, PPT, PPTX
            </p>
        </form>
        <?php endif; ?>
        
        <?php if (empty($archivos)): ?>
        <p style="color: var(--color-texto-claro); padding: 1rem 0;">No hay archivos adjuntos.</p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Archivo</th>
                    <th>Tamaño</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($archivos as $archivo): ?>
                <tr>
                    <td>
                        <a href="/alerta halcon/alerta halcon/public/descargar.php?tipo=tarea&id=<?php echo $archivo['id_archivo']; ?>" target="_blank">
                            <?php echo htmlspecialchars($archivo['nombre_original']); ?>
                        </a>
                    </td>
                    <td><?php echo number_format($archivo['tamanio'] / 1024, 2); ?> KB</td>
                    <td>
                        <a href="/alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=<?php echo $idTarea; ?>&eliminar_archivo=<?php echo $archivo['id_archivo']; ?>" 
                           class="btn btn-sm btn-error"
                           onclick="return confirm('¿Eliminar este archivo?');">
                            Eliminar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    
    <div style="margin-top: 1.5rem;">
        <a href="/alerta halcon/alerta halcon/public/docente/tareas.php?tema=<?php echo $tarea['id_tema']; ?>" class="btn btn-secundario">← Volver a Tareas</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
