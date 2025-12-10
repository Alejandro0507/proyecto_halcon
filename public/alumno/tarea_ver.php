<?php
/**
 * Ver Tarea y Entregar (Alumno) - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/models/Tarea.php';
require_once __DIR__ . '/../../src/models/Clase.php';
require_once __DIR__ . '/../../src/controllers/EntregaController.php';

requerirRol('alumno');

$idTarea = $_GET['id'] ?? null;

if (!$idTarea) {
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

$tareaModel = new Tarea();
$claseModel = new Clase();
$entregaController = new EntregaController();

$tarea = $tareaModel->obtenerPorId($idTarea);

if (!$tarea) {
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

// Verificar inscripción
if (!$claseModel->alumnoInscrito($tarea['id_clase'], getUsuarioId())) {
    setMensaje('error', 'No estás inscrito en esta clase');
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

$archivosTarea = $tareaModel->obtenerArchivos($idTarea);
$miEntrega = $entregaController->obtenerMiEntrega($idTarea);
$archivosEntrega = $miEntrega ? $entregaController->obtenerArchivos($miEntrega['id_entrega']) : [];

$error = null;

// Procesar entrega
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivos'])) {
    $resultado = $entregaController->entregarTarea($idTarea, $_FILES['archivos']);
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/alumno/tarea_ver.php?id=' . $idTarea);
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

// Verificar si está fuera de tiempo
$fueraDeTiempo = $tarea['fecha_limite'] && strtotime($tarea['fecha_limite']) < time();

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
            <a href="/alerta halcon/alerta halcon/public/alumno/clase_ver.php?id=<?php echo $tarea['id_clase']; ?>" class="btn btn-secundario">← Volver</a>
        </div>
        
        <div style="padding: 1rem 0;">
            <?php if ($tarea['descripcion']): ?>
            <div style="margin-bottom: 1rem;">
                <h4 style="margin-bottom: 0.5rem;">Instrucciones:</h4>
                <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($tarea['descripcion']); ?></p>
            </div>
            <?php endif; ?>
            
            <div style="display: flex; gap: 2rem; font-size: 0.875rem;">
                <?php if ($tarea['fecha_limite']): ?>
                <span style="<?php echo $fueraDeTiempo ? 'color: var(--color-error);' : ''; ?>">
                    📅 <strong>Fecha límite:</strong> <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_limite'])); ?>
                    <?php if ($fueraDeTiempo): ?> (Vencida)<?php endif; ?>
                </span>
                <?php endif; ?>
                <span>⭐ <strong>Puntos:</strong> <?php echo $tarea['puntos_max']; ?></span>
            </div>
        </div>
    </div>
    
    <!-- Material del docente -->
    <?php if (!empty($archivosTarea)): ?>
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">📎 Material de la Tarea</h3>
        <table class="tabla">
            <tbody>
                <?php foreach ($archivosTarea as $archivo): ?>
                <tr>
                    <td><?php echo htmlspecialchars($archivo['nombre_original']); ?></td>
                    <td style="text-align: right;">
                        <a href="/alerta halcon/alerta halcon/public/descargar.php?tipo=tarea&id=<?php echo $archivo['id_archivo']; ?>" 
                           class="btn btn-sm btn-primario" target="_blank">
                            Descargar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
    
    <!-- Mi entrega -->
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">📝 Mi Entrega</h3>
        
        <?php if ($miEntrega): ?>
        <div style="padding: 1rem; background: var(--color-fondo); border-radius: var(--radio-borde); margin-bottom: 1rem;">
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <strong>Estatus:</strong>
                    <?php
                    $estatusClase = [
                        'pendiente' => 'color: var(--color-advertencia);',
                        'entregada' => 'color: var(--color-primario);',
                        'calificada' => 'color: var(--color-exito);',
                        'tarde' => 'color: var(--color-error);'
                    ];
                    ?>
                    <span style="<?php echo $estatusClase[$miEntrega['estatus']] ?? ''; ?>; font-weight: bold;">
                        <?php echo ucfirst($miEntrega['estatus']); ?>
                    </span>
                </div>
                <div>
                    <strong>Fecha de entrega:</strong> <?php echo date('d/m/Y H:i', strtotime($miEntrega['fecha_entrega'])); ?>
                </div>
                <?php if ($miEntrega['calificacion'] !== null): ?>
                <div>
                    <strong>Calificación:</strong> 
                    <span style="font-size: 1.25rem; font-weight: bold; color: var(--color-exito);">
                        <?php echo $miEntrega['calificacion']; ?> / <?php echo $tarea['puntos_max']; ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if ($miEntrega['comentario_docente']): ?>
            <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--color-borde);">
                <strong>Comentario del docente:</strong>
                <p style="margin-top: 0.5rem;"><?php echo htmlspecialchars($miEntrega['comentario_docente']); ?></p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Archivos entregados -->
        <?php if (!empty($archivosEntrega)): ?>
        <h4 style="margin-bottom: 0.5rem;">Archivos entregados:</h4>
        <table class="tabla">
            <tbody>
                <?php foreach ($archivosEntrega as $archivo): ?>
                <tr>
                    <td><?php echo htmlspecialchars($archivo['nombre_original']); ?></td>
                    <td><?php echo number_format($archivo['tamanio'] / 1024, 2); ?> KB</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        <?php endif; ?>
        
        <!-- Formulario de entrega -->
        <?php if ($miEntrega && $miEntrega['estatus'] === 'calificada'): ?>
        <div class="alerta alerta-info">
            Esta tarea ya ha sido calificada y no puede modificarse.
        </div>
        <?php else: ?>
        
        <?php if ($error): ?>
        <div class="alerta alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($fueraDeTiempo): ?>
        <div class="alerta alerta-advertencia">
            ⚠️ La fecha límite ha pasado. Tu entrega se marcará como "tarde".
        </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-grupo">
                <label for="archivos"><?php echo $miEntrega ? 'Re-entregar archivos (reemplazará los anteriores):' : 'Selecciona tus archivos:'; ?></label>
                <input type="file" name="archivos[]" id="archivos" multiple required>
                <p style="font-size: 0.75rem; color: var(--color-texto-claro); margin-top: 0.5rem;">
                    Máximo 5 archivos, 10MB cada uno. Formatos: PDF, DOC, DOCX, TXT, JPG, PNG, ZIP, RAR, XLS, PPT
                </p>
            </div>
            
            <button type="submit" class="btn btn-primario">
                <?php echo $miEntrega ? 'Re-entregar Tarea' : 'Entregar Tarea'; ?>
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
