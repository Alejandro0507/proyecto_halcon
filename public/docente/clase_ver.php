<?php
/**
 * Ver Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/controllers/ClaseController.php';

requerirRol('docente');

$idClase = $_GET['id'] ?? null;

if (!$idClase) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$controller = new ClaseController();

// Verificar propiedad
if (!$controller->esPropietario($idClase)) {
    setMensaje('error', 'No tienes acceso a esta clase');
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$clase = $controller->obtenerClase($idClase);
$alumnos = $controller->obtenerAlumnos($idClase);

if (!$clase) {
    header('Location: /alerta halcon/alerta halcon/public/docente/clases.php');
    exit;
}

$titulo = $clase['nombre'] . ' - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <!-- Encabezado de la clase -->
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title"><?php echo htmlspecialchars($clase['nombre']); ?></h2>
                <p style="color: var(--color-texto-claro);">Periodo: <?php echo htmlspecialchars($clase['periodo']); ?></p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="/alerta halcon/alerta halcon/public/docente/clase_editar.php?id=<?php echo $idClase; ?>" class="btn btn-secundario">Editar</a>
                <a href="/alerta halcon/alerta halcon/public/docente/temas.php?clase=<?php echo $idClase; ?>" class="btn btn-primario">Ver Temas</a>
            </div>
        </div>
        
        <?php if ($clase['descripcion']): ?>
        <p style="padding: 1rem 0; color: var(--color-texto-claro);">
            <?php echo htmlspecialchars($clase['descripcion']); ?>
        </p>
        <?php endif; ?>
    </div>
    
    <!-- Sección de Alumnos -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="card-header">
            <h3 class="card-title">Alumnos Inscritos (<?php echo count($alumnos); ?>)</h3>
            <a href="/alerta halcon/alerta halcon/public/docente/clase_alumnos.php?id=<?php echo $idClase; ?>" class="btn btn-primario btn-sm">+ Agregar Alumno</a>
        </div>
        
        <?php if (empty($alumnos)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No hay alumnos inscritos en esta clase.
        </p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Fecha Inscripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td><?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($alumno['email']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($alumno['fecha_inscripcion'])); ?></td>
                    <td>
                        <a href="/alerta halcon/alerta halcon/public/docente/clase_remover_alumno.php?clase=<?php echo $idClase; ?>&alumno=<?php echo $alumno['id_usuario']; ?>" 
                           class="btn btn-sm btn-error"
                           data-confirmar="¿Estás seguro de remover a este alumno de la clase?">
                            Remover
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    
    <!-- Acceso rápido -->
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">Acciones Rápidas</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="/alerta halcon/alerta halcon/public/docente/temas.php?clase=<?php echo $idClase; ?>" class="btn btn-primario">📚 Gestionar Temas</a>
            <a href="/alerta halcon/alerta halcon/public/docente/calificaciones.php?clase=<?php echo $idClase; ?>" class="btn btn-secundario">📊 Calificaciones Finales</a>
        </div>
    </div>
    
    <div style="margin-top: 1.5rem;">
        <a href="/alerta halcon/alerta halcon/public/docente/clases.php" class="btn btn-secundario">← Volver a Mis Clases</a>
    </div>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
