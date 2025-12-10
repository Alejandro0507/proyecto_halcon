<?php
/**
 * Crear Nueva Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';

requerirRol('docente');

$error = null;

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new ClaseController();
    $resultado = $controller->crear($_POST);
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/docente/clase_ver.php?id=' . $resultado['id_clase']);
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Nueva Clase - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            <h2 class="card-title">Crear Nueva Clase</h2>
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
                    placeholder="Ej: Programación Web"
                    value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="periodo">Periodo *</label>
                <input 
                    type="text" 
                    id="periodo" 
                    name="periodo" 
                    placeholder="Ej: 2024-2"
                    value="<?php echo htmlspecialchars($_POST['periodo'] ?? ''); ?>"
                    required
                >
            </div>
            
            <div class="form-grupo">
                <label for="descripcion">Descripción</label>
                <textarea 
                    id="descripcion" 
                    name="descripcion" 
                    rows="4"
                    placeholder="Describe brevemente el contenido de la clase..."
                ><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea>
            </div>
            
            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <button type="submit" class="btn btn-primario">Crear Clase</button>
                <a href="/alerta halcon/alerta halcon/public/docente/clases.php" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
