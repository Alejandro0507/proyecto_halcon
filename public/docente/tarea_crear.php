<?php
/**
 * Crear Nueva Tarea - Alerta Halcón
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

// Verificar propiedad
if (!$temaController->esPropietario($idTema)) {
    setMensaje('error', 'No tienes acceso a este tema');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$tema = $temaController->obtenerTema($idTema);
$error = null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tareaController = new TareaController();
    $_POST['id_tema'] = $idTema;
    $resultado = $tareaController->crear($_POST);
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=' . $resultado['id_tarea']);
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Nueva Tarea - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Crear Nueva Tarea</h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($tema['clase_nombre']); ?> → <?php echo htmlspecialchars($tema['titulo']); ?>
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
                    placeholder="Ej: Ejercicio 1 - Variables"
                    value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="descripcion">Instrucciones</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    rows="6"
                    placeholder="Describe las instrucciones de la tarea..."
                ><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-grupo">
                    <label for="fecha_limite">Fecha Límite</label>
                    <input 
                        type="datetime-local" 
                        id="fecha_limite" 
                        name="fecha_limite"
                        value="<?php echo htmlspecialchars($_POST['fecha_limite'] ?? ''); ?>"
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
                        value="<?php echo htmlspecialchars($_POST['puntos_max'] ?? '100'); ?>"
                    >
                </div>
            </div>
            
            <div class="alerta alerta-info">
                <strong>Nota:</strong> Podrás agregar archivos adjuntos después de crear la tarea.
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primario">Crear Tarea</button>
                <a href="/alerta halcon/alerta halcon/public/docente/tareas.php?tema=<?php echo $idTema; ?>" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
