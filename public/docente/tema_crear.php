<?php
/**
 * Crear Nuevo Tema - Alerta Halcón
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

// Verificar propiedad
if (!$claseController->esPropietario($idClase)) {
    setMensaje('error', 'No tienes acceso a esta clase');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$clase = $claseController->obtenerClase($idClase);
$error = null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $temaController = new TemaController();
    $_POST['id_clase'] = $idClase;
    $resultado = $temaController->crear($_POST);
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/docente/temas.php?clase=' . $idClase);
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Nuevo Tema - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            <div>
                <h2 class="card-title">Crear Nuevo Tema</h2>
                <p style="color: var(--color-texto-claro);"><?php echo htmlspecialchars($clase['nombre']); ?></p>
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
                    placeholder="Ej: Unidad 1 - Introducción"
                    value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="descripcion">Descripción</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    rows="4"
                    placeholder="Describe el contenido de este tema..."
                ><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primario">Crear Tema</button>
                <a href="/alerta halcon/alerta halcon/public/docente/temas.php?clase=<?php echo $idClase; ?>" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
