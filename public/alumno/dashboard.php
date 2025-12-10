<?php
/**
 * Dashboard del Alumno - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/CalificacionController.php';
require_once __DIR__ . '/../../src/models/Clase.php';

requerirRol('alumno');

$calController = new CalificacionController();
$claseModel = new Clase();

$misClases = $claseModel->obtenerClasesAlumno(getUsuarioId());
$materialesPorLiberar = $calController->obtenerMisMaterialesPorLiberar();
$promedio = $calController->obtenerMiPromedio();
$resumenEstatus = $calController->obtenerResumenEstatus();

$titulo = 'Dashboard - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <h1 style="margin-bottom: 1.5rem;">Bienvenido, <?php echo getUsuarioNombre(); ?></h1>
    
    <!-- Resumen rápido -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--color-primario);">
                <?php echo count($misClases); ?>
            </div>
            <div style="color: var(--color-texto-claro);">Clases Inscritas</div>
        </div>
        
        <div class="card" style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--color-exito);">
                <?php echo $promedio ?? '-'; ?>
            </div>
            <div style="color: var(--color-texto-claro);">Promedio General</div>
        </div>
        
        <div class="card" style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--color-exito);">
                <?php echo $resumenEstatus['Acreditada'] ?? 0; ?>
            </div>
            <div style="color: var(--color-texto-claro);">Acreditadas</div>
        </div>
        
        <div class="card" style="text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--color-error);">
                <?php echo count($materialesPorLiberar); ?>
            </div>
            <div style="color: var(--color-texto-claro);">Por Liberar</div>
        </div>
    </div>
    
    <div class="clases-grid">
        <div class="card">
            <h3>📚 Mis Clases</h3>
            <p style="color: var(--color-texto-claro); margin: 1rem 0;">
                Accede a tus clases inscritas y revisa las tareas.
            </p>
            <a href="/alerta halcon/alerta halcon/public/alumno/clases.php" class="btn btn-primario">Ver Clases</a>
        </div>
        
        <div class="card">
            <h3>📊 Mis Calificaciones</h3>
            <p style="color: var(--color-texto-claro); margin: 1rem 0;">
                Consulta tus calificaciones finales por clase.
            </p>
            <a href="/alerta halcon/alerta halcon/public/alumno/calificaciones.php" class="btn btn-primario">Ver Calificaciones</a>
        </div>
        
        <div class="card">
            <h3>⚠️ Materiales por Liberar</h3>
            <p style="color: var(--color-texto-claro); margin: 1rem 0;">
                <?php if (count($materialesPorLiberar) > 0): ?>
                    Tienes <strong style="color: var(--color-error);"><?php echo count($materialesPorLiberar); ?></strong> materia(s) pendiente(s).
                <?php else: ?>
                    ¡No tienes materias pendientes!
                <?php endif; ?>
            </p>
            <a href="/alerta halcon/alerta halcon/public/alumno/materiales_liberar.php" class="btn btn-primario">Ver Detalle</a>
        </div>
    </div>
    
    <!-- Materiales por liberar (alerta) -->
    <?php if (count($materialesPorLiberar) > 0): ?>
    <div class="card" style="margin-top: 2rem; border-left: 4px solid var(--color-error);">
        <h3 style="color: var(--color-error); margin-bottom: 1rem;">⚠️ Atención: Materiales por Liberar</h3>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Clase</th>
                    <th>Periodo</th>
                    <th>Calificación</th>
                    <th>Estatus</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materialesPorLiberar as $mat): ?>
                <tr>
                    <td><?php echo htmlspecialchars($mat['clase_nombre']); ?></td>
                    <td><?php echo htmlspecialchars($mat['periodo']); ?></td>
                    <td><?php echo $mat['calificacion_final'] ?? '-'; ?></td>
                    <td style="color: var(--color-error);"><?php echo $mat['estatus']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
