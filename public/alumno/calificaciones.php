<?php
/**
 * Mis Calificaciones (Alumno) - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/CalificacionController.php';

requerirRol('alumno');

$controller = new CalificacionController();
$calificaciones = $controller->obtenerMisCalificaciones();
$promedio = $controller->obtenerMiPromedio();

$titulo = 'Mis Calificaciones - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Mis Calificaciones</h2>
                <?php if ($promedio): ?>
                <p style="color: var(--color-texto-claro);">
                    Promedio General: <strong style="font-size: 1.25rem; color: var(--color-exito);"><?php echo $promedio; ?></strong>
                </p>
                <?php endif; ?>
            </div>
            <a href="/alerta halcon/alerta halcon/public/alumno/dashboard.php" class="btn btn-secundario">← Dashboard</a>
        </div>
        
        <?php if (empty($calificaciones)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            Aún no tienes calificaciones registradas.
        </p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Clase</th>
                    <th>Periodo</th>
                    <th>Docente</th>
                    <th>Calificación</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($calificaciones as $cal): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($cal['clase_nombre']); ?></strong></td>
                    <td><?php echo htmlspecialchars($cal['periodo']); ?></td>
                    <td><?php echo htmlspecialchars($cal['docente_nombre'] . ' ' . $cal['docente_apellidos']); ?></td>
                    <td>
                        <?php if ($cal['calificacion_final'] !== null): ?>
                            <strong style="font-size: 1.125rem;"><?php echo $cal['calificacion_final']; ?></strong>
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
                        <span style="color: <?php echo $estatusColores[$cal['estatus']] ?? ''; ?>; font-weight: bold;">
                            <?php echo $cal['estatus']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
