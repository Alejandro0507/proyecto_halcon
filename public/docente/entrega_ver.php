<?php
/**
 * Ver y Calificar Entrega - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/EntregaController.php';

requerirRol('docente');

$idEntrega = $_GET['id'] ?? null;

if (!$idEntrega) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$controller = new EntregaController();

// Verificar propiedad
if (!$controller->esPropietarioDocente($idEntrega)) {
    setMensaje('error', 'No tienes acceso a esta entrega');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$entrega = $controller->obtenerEntrega($idEntrega);
$archivos = $controller->obtenerArchivos($idEntrega);
$error = null;

if (!$entrega) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

// Procesar calificación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultado = $controller->calificar(
        $idEntrega, 
        $_POST['calificacion'], 
        $_POST['comentario'] ?? ''
    );
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/docente/entrega_ver.php?id=' . $idEntrega);
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Revisar Entrega - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <!-- Info del alumno y tarea -->
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Entrega de <?php echo htmlspecialchars($entrega['nombre'] . ' ' . $entrega['apellidos']); ?></h2>
                <p style="color: var(--color-texto-claro);">
                    Tarea: <?php echo htmlspecialchars($entrega['tarea_titulo']); ?>
                </p>
            </div>
            <a href="/alerta halcon/alerta halcon/public/docente/entregas.php?tarea=<?php echo $entrega['id_tarea']; ?>" class="btn btn-secundario">← Volver</a>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; padding: 1rem 0;">
            <div>
                <strong>Email:</strong><br>
                <?php echo htmlspecialchars($entrega['email']); ?>
            </div>
            <div>
                <strong>Fecha de entrega:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($entrega['fecha_entrega'])); ?>
            </div>
            <div>
                <strong>Estatus:</strong><br>
                <?php
                $estatusClase = [
                    'pendiente' => 'color: var(--color-advertencia);',
                    'entregada' => 'color: var(--color-primario);',
                    'calificada' => 'color: var(--color-exito);',
                    'tarde' => 'color: var(--color-error);'
                ];
                ?>
                <span style="<?php echo $estatusClase[$entrega['estatus']] ?? ''; ?>; font-weight: bold;">
                    <?php echo ucfirst($entrega['estatus']); ?>
                </span>
            </div>
        </div>
    </div>
    
    <!-- Archivos entregados -->
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">Archivos Entregados (<?php echo count($archivos); ?>)</h3>
        
        <?php if (empty($archivos)): ?>
        <p style="color: var(--color-texto-claro);">No hay archivos en esta entrega.</p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Archivo</th>
                    <th>Tamaño</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($archivos as $archivo): ?>
                <tr>
                    <td><?php echo htmlspecialchars($archivo['nombre_original']); ?></td>
                    <td><?php echo number_format($archivo['tamanio'] / 1024, 2); ?> KB</td>
                    <td>
                        <a href="/alerta halcon/alerta halcon/public/descargar.php?tipo=entrega&id=<?php echo $archivo['id_archivo']; ?>" 
                           class="btn btn-sm btn-primario" target="_blank">
                            Descargar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    
    <!-- Formulario de calificación -->
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">Calificar Entrega</h3>
        
        <?php if ($error): ?>
        <div class="alerta alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-row">
                <div class="form-grupo">
                    <label for="calificacion">Calificación (0 - <?php echo $entrega['puntos_max']; ?>)</label>
                    <input 
                        type="number" 
                        id="calificacion" 
                        name="calificacion"
                        min="0"
                        max="<?php echo $entrega['puntos_max']; ?>"
                        step="0.01"
                        value="<?php echo $entrega['calificacion'] ?? ''; ?>"
                        required
                    >
                </div>
            </div>
            
            <div class="form-grupo">
                <label for="comentario">Comentario / Retroalimentación</label>
                <textarea 
                    id="comentario" 
                    name="comentario" 
                    rows="4"
                    placeholder="Escribe un comentario para el alumno..."
                ><?php echo htmlspecialchars($entrega['comentario_docente'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primario">
                <?php echo $entrega['calificacion'] !== null ? 'Actualizar Calificación' : 'Guardar Calificación'; ?>
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
