<?php
/**
 * Editar Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';

requerirRol('docente');

$idClase = $_GET['id'] ?? null;

if (!$idClase) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$controller = new ClaseController();

// Verificar propiedad
if (!$controller->esPropietario($idClase)) {
    setMensaje('error', 'No tienes acceso a esta clase');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$clase = $controller->obtenerClase($idClase);
$error = null;

if (!$clase) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si es eliminación
    if (isset($_POST['eliminar'])) {
        $resultado = $controller->eliminar($idClase);
        if ($resultado['exito']) {
            setMensaje('exito', $resultado['mensaje']);
            header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    } else {
        // Actualización normal
        $_POST['activa'] = isset($_POST['activa']) ? 1 : 0;
        $resultado = $controller->actualizar($idClase, $_POST);
        
        if ($resultado['exito']) {
            setMensaje('exito', $resultado['mensaje']);
            header('Location: /alerta halcon/alerta halcon/public/docente/clase_ver.php?id=' . $idClase);
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = 'Editar Clase - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            <h2 class="card-title">Editar Clase</h2>
        </div>
        
        <?php if ($error): ?>
        <div class="alerta alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-grupo">
                <label for="nombre">Nombre de la Clase *</label>
                <input 
                    type="text" 
                    id="nombre" 
                    name="nombre" 
                    value="<?php echo htmlspecialchars($clase['nombre']); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="periodo">Periodo *</label>
                <input 
                    type="text" 
                    id="periodo" 
                    name="periodo" 
                    value="<?php echo htmlspecialchars($clase['periodo']); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="descripcion">Descripción</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    rows="4"
                ><?php echo htmlspecialchars($clase['descripcion']); ?></textarea>
            </div>
            
            <div class="form-grupo">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input 
                        type="checkbox" 
                        name="activa" 
                        <?php echo $clase['activa'] ? 'checked' : ''; ?>
                    >
                    Clase activa (visible para alumnos)
                </label>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primario">Guardar Cambios</button>
                <a href="/alerta halcon/alerta halcon/public/docente/clase_ver.php?id=<?php echo $idClase; ?>" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
        
        <!-- Zona de peligro -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--color-borde);">
            <h4 style="color: var(--color-error); margin-bottom: 1rem;">Zona de Peligro</h4>
            <form method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta clase? Esta acción no se puede deshacer.');">
                <input type="hidden" name="eliminar" value="1">
                <button type="submit" class="btn btn-error">Eliminar Clase</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
