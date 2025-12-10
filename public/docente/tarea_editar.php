<?php
/**
 * Editar Tarea - Alerta Halcón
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
$error = null;

if (!$tarea) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['eliminar'])) {
        $resultado = $controller->eliminar($idTarea);
        if ($resultado['exito']) {
            setMensaje('exito', $resultado['mensaje']);
            header('Location: /alerta halcon/alerta halcon/public/docente/tareas.php?tema=' . $tarea['id_tema']);
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    } else {
        $resultado = $controller->actualizar($idTarea, $_POST);
        
        if ($resultado['exito']) {
            setMensaje('exito', $resultado['mensaje']);
            header('Location: /alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=' . $idTarea);
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

// Formatear fecha para el input
$fechaLimite = $tarea['fecha_limite'] ? date('Y-m-d\TH:i', strtotime($tarea['fecha_limite'])) : '';

$titulo = 'Editar Tarea - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Editar Tarea</h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($tarea['clase_nombre']); ?> → <?php echo htmlspecialchars($tarea['tema_titulo']); ?>
                </p>
            </div>
        </div>
        
        <?php if ($error): ?>
        <div class="alerta alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-grupo">
                <label for="titulo">Título de la Tarea *</label>
                <input 
                    type="text" 
                    id="titulo" 
                    name="titulo" 
                    value="<?php echo htmlspecialchars($tarea['titulo']); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="descripcion">Instrucciones</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    rows="6"
                ><?php echo htmlspecialchars($tarea['descripcion']); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-grupo">
                    <label for="fecha_limite">Fecha Límite</label>
                    <input 
                        type="datetime-local" 
                        id="fecha_limite" 
                        name="fecha_limite"
                        value="<?php echo $fechaLimite; ?>"
                    >
                </div>
                
                <div class="form-grupo">
                    <label for="puntos_max">Puntos Máximos</label>
                    <input 
                        type="number" 
                        id="puntos_max" 
                        name="puntos_max"
                        min="0"
                        max="1000"
                        value="<?php echo htmlspecialchars($tarea['puntos_max']); ?>"
                    >
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primario">Guardar Cambios</button>
                <a href="/alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=<?php echo $idTarea; ?>" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
        
        <!-- Zona de peligro -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--color-borde);">
            <h4 style="color: var(--color-error); margin-bottom: 1rem;">Zona de Peligro</h4>
            <p style="font-size: 0.875rem; color: var(--color-texto-claro); margin-bottom: 1rem;">
                Al eliminar la tarea, también se eliminarán todos los archivos y entregas asociadas.
            </p>
            <form method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta tarea? Esta acción no se puede deshacer.');">
                <input type="hidden" name="eliminar" value="1">
                <button type="submit" class="btn btn-error">Eliminar Tarea</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
