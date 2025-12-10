<?php
/**
 * Lista de Entregas de una Tarea - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/TareaController.php';
require_once __DIR__ . '/../../src/controllers/EntregaController.php';

requerirRol('docente');

$idTarea = $_GET['tarea'] ?? null;

if (!$idTarea) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$tareaController = new TareaController();
$entregaController = new EntregaController();

// Verificar propiedad
if (!$tareaController->esPropietario($idTarea)) {
    setMensaje('error', 'No tienes acceso a esta tarea');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$tarea = $tareaController->obtenerTarea($idTarea);
$entregas = $entregaController->obtenerEntregasTarea($idTarea);

$titulo = 'Entregas - ' . $tarea['titulo'];
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Entregas de la Tarea</h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($tarea['clase_nombre']); ?> → 
                    <?php echo htmlspecialchars($tarea['tema_titulo']); ?> → 
                    <?php echo htmlspecialchars($tarea['titulo']); ?>
                </p>
            </div>
            <a href="/alerta halcon/alerta halcon/public/docente/tarea_ver.php?id=<?php echo $idTarea; ?>" class="btn btn-secundario">← Volver</a>
        </div>
        
        <?php if (empty($entregas)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            Aún no hay entregas para esta tarea.
        </p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Alumno</th>
                    <th>Fecha Entrega</th>
                    <th>Archivos</th>
                    <th>Estatus</th>
                    <th>Calificación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($entregas as $entrega): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($entrega['nombre'] . ' ' . $entrega['apellidos']); ?></strong>
                        <br><small style="color: var(--color-texto-claro);"><?php echo htmlspecialchars($entrega['email']); ?></small>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($entrega['fecha_entrega'])); ?></td>
                    <td><?php echo $entrega['total_archivos']; ?> archivo(s)</td>
                    <td>
                        <?php
                        $estatusClase = [
                            'pendiente' => 'color: var(--color-advertencia);',
                            'entregada' => 'color: var(--color-primario);',
                            'calificada' => 'color: var(--color-exito);',
                            'tarde' => 'color: var(--color-error);'
                        ];
                        ?>
                        <span style="<?php echo $estatusClase[$entrega['estatus']] ?? ''; ?>">
                            <?php echo ucfirst($entrega['estatus']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($entrega['calificacion'] !== null): ?>
                            <strong><?php echo $entrega['calificacion']; ?></strong> / <?php echo $tarea['puntos_max']; ?>
                        <?php else: ?>
                            <span style="color: var(--color-texto-claro);">Sin calificar</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/alerta halcon/alerta halcon/public/docente/entrega_ver.php?id=<?php echo $entrega['id_entrega']; ?>" class="btn btn-sm btn-primario">
                            Revisar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
