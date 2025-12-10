<?php
/**
 * Calificaciones de Tareas por Clase (Alumno) - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Muestra el resumen de calificaciones de todas las tareas de una clase
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/models/Clase.php';
require_once __DIR__ . '/../../src/models/Entrega.php';
require_once __DIR__ . '/../../src/models/CalificacionFinal.php';

requerirRol('alumno');

$idClase = $_GET['id'] ?? null;

if (!$idClase) {
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

$claseModel = new Clase();
$entregaModel = new Entrega();
$calFinalModel = new CalificacionFinal();

// Verificar inscripción
if (!$claseModel->alumnoInscrito($idClase, getUsuarioId())) {
    setMensaje('error', 'No estás inscrito en esta clase');
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

$clase = $claseModel->obtenerPorId($idClase);
$tareas = $entregaModel->obtenerResumenCalificacionesClase($idClase, getUsuarioId());
$promedio = $entregaModel->calcularPromedioClase($idClase, getUsuarioId());
$calFinal = $calFinalModel->obtenerPorAlumnoClase($idClase, getUsuarioId());

// Agrupar tareas por tema
$tareasPorTema = [];
foreach ($tareas as $tarea) {
    $tareasPorTema[$tarea['tema_titulo']][] = $tarea;
}

$titulo = 'Mis Calificaciones - ' . $clase['nombre'];
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <!-- Encabezado -->
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Mis Calificaciones</h2>
                <p style="color: var(--color-texto-claro);">
                    <?php echo htmlspecialchars($clase['nombre']); ?> - <?php echo htmlspecialchars($clase['periodo']); ?>
                </p>
            </div>
            <a href="/alerta halcon/alerta halcon/public/alumno/clase_ver.php?id=<?php echo $idClase; ?>" class="btn btn-secundario">← Volver a Clase</a>
        </div>
        
        <!-- Resumen -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--color-borde);">
            <div style="text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--color-primario);">
                    <?php echo $promedio['puntos_obtenidos'] ?? 0; ?> / <?php echo $promedio['puntos_totales'] ?? 0; ?>
                </div>
                <div style="color: var(--color-texto-claro); font-size: 0.875rem;">Puntos Obtenidos</div>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--color-exito);">
                    <?php 
                    if ($promedio['puntos_totales'] > 0) {
                        echo round(($promedio['puntos_obtenidos'] / $promedio['puntos_totales']) * 100, 1) . '%';
                    } else {
                        echo '-';
                    }
                    ?>
                </div>
                <div style="color: var(--color-texto-claro); font-size: 0.875rem;">Porcentaje</div>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 1.5rem; font-weight: bold;">
                    <?php echo $promedio['tareas_calificadas'] ?? 0; ?> / <?php echo count($tareas); ?>
                </div>
                <div style="color: var(--color-texto-claro); font-size: 0.875rem;">Tareas Calificadas</div>
            </div>
            
            <div style="text-align: center;">
                <?php if ($calFinal && $calFinal['calificacion_final'] !== null): ?>
                <div style="font-size: 1.5rem; font-weight: bold; color: <?php echo $calFinal['estatus'] === 'Acreditada' ? 'var(--color-exito)' : 'var(--color-error)'; ?>;">
                    <?php echo $calFinal['calificacion_final']; ?>
                </div>
                <div style="color: var(--color-texto-claro); font-size: 0.875rem;"><?php echo $calFinal['estatus']; ?></div>
                <?php else: ?>
                <div style="font-size: 1.5rem; font-weight: bold; color: var(--color-texto-claro);">-</div>
                <div style="color: var(--color-texto-claro); font-size: 0.875rem;">Calificación Final</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Detalle por Tema -->
    <?php if (empty($tareas)): ?>
    <div class="card" style="margin-top: 1.5rem;">
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No hay tareas asignadas en esta clase.
        </p>
    </div>
    <?php else: ?>
    
    <?php foreach ($tareasPorTema as $tema => $tareasDelTema): ?>
    <div class="card" style="margin-top: 1.5rem;">
        <h3 style="margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--color-borde);">
            📚 <?php echo htmlspecialchars($tema); ?>
        </h3>
        
        <table class="tabla">
            <thead>
                <tr>
                    <th>Tarea</th>
                    <th>Fecha Límite</th>
                    <th>Estado</th>
                    <th>Calificación</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tareasDelTema as $tarea): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($tarea['tarea_titulo']); ?></strong>
                        <?php if ($tarea['comentario_docente']): ?>
                        <br><small style="color: var(--color-texto-claro);">💬 <?php echo htmlspecialchars(substr($tarea['comentario_docente'], 0, 50)); ?><?php echo strlen($tarea['comentario_docente']) > 50 ? '...' : ''; ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($tarea['fecha_limite']): ?>
                            <?php 
                            $vencida = strtotime($tarea['fecha_limite']) < time();
                            ?>
                            <span style="<?php echo $vencida ? 'color: var(--color-error);' : ''; ?>">
                                <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_limite'])); ?>
                            </span>
                        <?php else: ?>
                            <span style="color: var(--color-texto-claro);">Sin límite</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $estadoColores = [
                            'pendiente' => 'var(--color-advertencia)',
                            'vencida' => 'var(--color-error)',
                            'entregada' => 'var(--color-primario)',
                            'calificada' => 'var(--color-exito)',
                            'tarde' => 'var(--color-error)'
                        ];
                        $estadoTexto = [
                            'pendiente' => 'Pendiente',
                            'vencida' => 'No entregada',
                            'entregada' => 'Entregada',
                            'calificada' => 'Calificada',
                            'tarde' => 'Entrega tardía'
                        ];
                        ?>
                        <span style="color: <?php echo $estadoColores[$tarea['estado']] ?? ''; ?>; font-weight: bold;">
                            <?php echo $estadoTexto[$tarea['estado']] ?? $tarea['estado']; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($tarea['calificacion'] !== null): ?>
                            <strong style="font-size: 1.1rem;"><?php echo $tarea['calificacion']; ?></strong>
                            <span style="color: var(--color-texto-claro);">/ <?php echo $tarea['puntos_max']; ?></span>
                        <?php else: ?>
                            <span style="color: var(--color-texto-claro);">- / <?php echo $tarea['puntos_max']; ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/alerta halcon/alerta halcon/public/alumno/tarea_ver.php?id=<?php echo $tarea['id_tarea']; ?>" class="btn btn-sm btn-primario">
                            Ver
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endforeach; ?>
    
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
