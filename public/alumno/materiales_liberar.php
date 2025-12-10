<?php
/**
 * Materiales por Liberar (Alumno) - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/CalificacionController.php';

requerirRol('alumno');

$controller = new CalificacionController();
$materiales = $controller->obtenerMisMaterialesPorLiberar();

$titulo = 'Materiales por Liberar - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">⚠️ Materiales por Liberar</h2>
                <p style="color: var(--color-texto-claro);">
                    Materias que requieren atención especial
                </p>
            </div>
            <a href="/alerta halcon/alerta halcon/public/alumno/dashboard.php" class="btn btn-secundario">← Dashboard</a>
        </div>
        
        <?php if (empty($materiales)): ?>
        <div class="text-center" style="padding: 3rem;">
            <span style="font-size: 4rem;">🎉</span>
            <h3 style="margin-top: 1rem; color: var(--color-exito);">¡Felicidades!</h3>
            <p style="color: var(--color-texto-claro);">No tienes materias pendientes por liberar.</p>
        </div>
        <?php else: ?>
        
        <div class="alerta alerta-advertencia" style="margin-bottom: 1rem;">
            <strong>Atención:</strong> Tienes <?php echo count($materiales); ?> materia(s) que requieren acción.
        </div>
        
        <table class="tabla">
            <thead>
                <tr>
                    <th>Clase</th>
                    <th>Periodo</th>
                    <th>Docente</th>
                    <th>Calificación</th>
                    <th>Estatus</th>
                    <th>Acción Requerida</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materiales as $mat): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($mat['clase_nombre']); ?></strong></td>
                    <td><?php echo htmlspecialchars($mat['periodo']); ?></td>
                    <td><?php echo htmlspecialchars($mat['docente_nombre'] . ' ' . $mat['docente_apellidos']); ?></td>
                    <td>
                        <?php if ($mat['calificacion_final'] !== null): ?>
                            <strong style="color: var(--color-error);"><?php echo $mat['calificacion_final']; ?></strong>
                        <?php else: ?>
                            <span style="color: var(--color-texto-claro);">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="color: var(--color-error); font-weight: bold;">
                            <?php echo $mat['estatus']; ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $acciones = [
                            'No Acreditada' => 'Contactar al docente',
                            'Extraordinario' => 'Presentar examen extraordinario',
                            'Recursar' => 'Inscribir nuevamente la materia'
                        ];
                        echo $acciones[$mat['estatus']] ?? 'Consultar con el docente';
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 2rem; padding: 1rem; background: var(--color-fondo); border-radius: var(--radio-borde);">
            <h4 style="margin-bottom: 0.5rem;">📌 Información Importante</h4>
            <ul style="color: var(--color-texto-claro); font-size: 0.875rem; margin-left: 1.5rem;">
                <li><strong>No Acreditada:</strong> Calificación insuficiente. Contacta a tu docente para conocer opciones.</li>
                <li><strong>Extraordinario:</strong> Debes presentar un examen extraordinario para acreditar la materia.</li>
                <li><strong>Recursar:</strong> Es necesario inscribir y cursar nuevamente la materia.</li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
