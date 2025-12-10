<?php
/**
 * Calificaciones Finales de una Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';
require_once __DIR__ . '/../../src/controllers/CalificacionController.php';

requerirRol('docente');

$idClase = $_GET['clase'] ?? null;

if (!$idClase) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$claseController = new ClaseController();
$calificacionController = new CalificacionController();

// Verificar propiedad
if (!$claseController->esPropietario($idClase)) {
    setMensaje('error', 'No tienes acceso a esta clase');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$clase = $claseController->obtenerClase($idClase);
$calificaciones = $calificacionController->obtenerCalificacionesClase($idClase);

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_calificacion'])) {
    $resultado = $calificacionController->actualizarCalificacion(
        $_POST['id_calificacion'],
        $_POST['calificacion_final'],
        $_POST['estatus']
    );
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
    } else {
        setMensaje('error', $resultado['mensaje']);
    }
    header('Location: /alerta halcon/alerta halcon/public/docente/calificaciones.php?clase=' . $idClase);
    exit;
}

$titulo = 'Calificaciones - ' . $clase['nombre'];
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Calificaciones Finales</h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($clase['nombre']); ?> - Periodo: <?php echo htmlspecialchars($clase['periodo']); ?>
                </p>
            </div>
            <a href="/alerta halcon/alerta halcon/public/docente/clase_ver.php?id=<?php echo $idClase; ?>" class="btn btn-secundario">← Volver</a>
        </div>
        
        <?php if (empty($calificaciones)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No hay alumnos inscritos en esta clase.
        </p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Alumno</th>
                    <th>Email</th>
                    <th>Calificación Final</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($calificaciones as $cal): ?>
                <tr>
                    <td><?php echo htmlspecialchars($cal['nombre'] . ' ' . $cal['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($cal['email']); ?></td>
                    <td>
                        <?php if ($cal['calificacion_final'] !== null): ?>
                            <strong><?php echo $cal['calificacion_final']; ?></strong>
                        <?php else: ?>
                            <span style="color: var(--color-texto-claro);">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $estatusColores = [
                            'Acreditada' => 'var(--color-exito)',
                            'No Acreditada' => 'var(--color-error)',
                            'Extraordinario' => 'var(--color-advertencia)',
                            'Recursar' => 'var(--color-error)',
                            'Pendiente' => 'var(--color-texto-claro)'
                        ];
                        ?>
                        <span style="color: <?php echo $estatusColores[$cal['estatus']] ?? ''; ?>;">
                            <?php echo $cal['estatus']; ?>
                        </span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primario" onclick="editarCalificacion(<?php echo htmlspecialchars(json_encode($cal)); ?>)">
                            Editar
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- Modal para editar calificación -->
<div id="modalCalificacion" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 400px; margin: 2rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">Editar Calificación</h3>
        <p id="modalAlumno" style="margin-bottom: 1rem; color: var(--color-texto-claro);"></p>
        
        <form method="POST">
            <input type="hidden" name="id_calificacion" id="modalIdCalificacion">
            
            <div class="form-grupo">
                <label for="modalCalFinal">Calificación Final (0-100)</label>
                <input type="number" id="modalCalFinal" name="calificacion_final" min="0" max="100" step="0.01">
            </div>
            
            <div class="form-grupo">
                <label for="modalEstatus">Estatus</label>
                <select id="modalEstatus" name="estatus" required>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Acreditada">Acreditada</option>
                    <option value="No Acreditada">No Acreditada</option>
                    <option value="Extraordinario">Extraordinario</option>
                    <option value="Recursar">Recursar</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primario">Guardar</button>
                <button type="button" class="btn btn-secundario" onclick="cerrarModal()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function editarCalificacion(cal) {
    document.getElementById('modalIdCalificacion').value = cal.id_calificacion;
    document.getElementById('modalAlumno').textContent = cal.nombre + ' ' + cal.apellidos;
    document.getElementById('modalCalFinal').value = cal.calificacion_final || '';
    document.getElementById('modalEstatus').value = cal.estatus;
    document.getElementById('modalCalificacion').style.display = 'flex';
}

function cerrarModal() {
    document.getElementById('modalCalificacion').style.display = 'none';
}

document.getElementById('modalCalificacion').addEventListener('click', function(e) {
    if (e.target === this) cerrarModal();
});
</script>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
