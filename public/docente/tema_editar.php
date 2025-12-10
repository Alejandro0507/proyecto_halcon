<?php
/**
 * Editar Tema - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/TemaController.php';

requerirRol('docente');

$idTema = $_GET['id'] ?? null;

if (!$idTema) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$controller = new TemaController();

// Verificar propiedad
if (!$controller->esPropietario($idTema)) {
    setMensaje('error', 'No tienes acceso a este tema');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$tema = $controller->obtenerTema($idTema);
$error = null;

if (!$tema) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['eliminar'])) {
        $resultado = $controller->eliminar($idTema);
        if ($resultado['exito']) {
            setMensaje('exito', $resultado['mensaje']);
            header('Location: /alerta halcon/alerta halcon/public/docente/temas.php?clase=' . $tema['id_clase']);
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    } else {
        $resultado = $controller->actualizar($idTema, $_POST);
        
        if ($resultado['exito']) {
            setMensaje('exito', $resultado['mensaje']);
            header('Location: /alerta halcon/alerta halcon/public/docente/temas.php?clase=' . $tema['id_clase']);
            exit;
        } else {
            $error = $resultado['mensaje'];
        }
    }
}

$titulo = 'Editar Tema - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Editar Tema</h2>
                <p style="color: var(--color-texto-claro);"><?php echo htmlspecialchars($tema['clase_nombre']); ?></p>
            </div>
        </div>
        
        <?php if ($error): ?>
        <div class="alerta alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" class="auth-form">
            <div class="form-grupo">
                <label for="titulo">Título del Tema *</label>
                <input 
                    type="text" 
                    id="titulo" 
                    name="titulo" 
                    value="<?php echo htmlspecialchars($tema['titulo']); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="descripcion">Descripción</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    rows="4"
                ><?php echo htmlspecialchars($tema['descripcion']); ?></textarea>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primario">Guardar Cambios</button>
                <a href="/alerta halcon/alerta halcon/public/docente/temas.php?clase=<?php echo $tema['id_clase']; ?>" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
        
        <!-- Zona de peligro -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--color-borde);">
            <h4 style="color: var(--color-error); margin-bottom: 1rem;">Zona de Peligro</h4>
            <p style="font-size: 0.875rem; color: var(--color-texto-claro); margin-bottom: 1rem;">
                Al eliminar el tema, también se eliminarán todas las tareas y archivos asociados.
            </p>
            <form method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este tema? Esta acción no se puede deshacer.');">
                <input type="hidden" name="eliminar" value="1">
                <button type="submit" class="btn btn-error">Eliminar Tema</button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
