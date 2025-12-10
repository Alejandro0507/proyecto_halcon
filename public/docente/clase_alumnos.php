<?php
/**
 * Agregar Alumnos a Clase - Alerta Halcón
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
$alumnosInscritos = $controller->obtenerAlumnos($idClase);
$todosAlumnos = $controller->obtenerTodosAlumnos();

// Filtrar alumnos que ya están inscritos
$alumnosInscritosIds = array_column($alumnosInscritos, 'id_usuario');
$alumnosDisponibles = array_filter($todosAlumnos, function($alumno) use ($alumnosInscritosIds) {
    return !in_array($alumno['id_usuario'], $alumnosInscritosIds);
});

$error = null;
$exito = null;

// Procesar agregar alumno
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_alumno'])) {
    $resultado = $controller->agregarAlumno($idClase, $_POST['id_alumno']);
    
    if ($resultado['exito']) {
        setMensaje('exito', $resultado['mensaje']);
        header('Location: /alerta halcon/alerta halcon/public/docente/clase_alumnos.php?id=' . $idClase);
        exit;
    } else {
        $error = $resultado['mensaje'];
    }
}

$titulo = 'Agregar Alumnos - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Agregar Alumnos</h2>
                <p style="color: var(--color-texto-claro);"><?php echo htmlspecialchars($clase['nombre']); ?></p>
            </div>
            <a href="/alerta halcon/alerta halcon/public/docente/clase_ver.php?id=<?php echo $idClase; ?>" class="btn btn-secundario">← Volver</a>
        </div>
        
        <?php if ($error): ?>
        <div class="alerta alerta-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (empty($alumnosDisponibles)): ?>
        <p class="text-center" style="padding: 2rem; color: var(--color-texto-claro);">
            No hay alumnos disponibles para agregar. Todos los alumnos registrados ya están inscritos en esta clase.
        </p>
        <?php else: ?>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnosDisponibles as $alumno): ?>
                <tr>
                    <td><?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($alumno['email']); ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="id_alumno" value="<?php echo $alumno['id_usuario']; ?>">
                            <button type="submit" class="btn btn-sm btn-primario">Agregar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    
    <!-- Alumnos ya inscritos -->
    <?php if (!empty($alumnosInscritos)): ?>
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">Alumnos ya inscritos (<?php echo count($alumnosInscritos); ?>)</h3>
        <table class="tabla">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnosInscritos as $alumno): ?>
                <tr>
                    <td><?php echo htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($alumno['email']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
