<?php
/**
 * Ver Clase (Alumno) - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

require_once __DIR__ . '/../../src/helpers/sesion.php';
require_once __DIR__ . '/../../src/models/Clase.php';
require_once __DIR__ . '/../../src/models/Tema.php';
require_once __DIR__ . '/../../src/models/Tarea.php';

requerirRol('alumno');

$idClase = $_GET['id'] ?? null;

if (!$idClase) {
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

$claseModel = new Clase();
$temaModel = new Tema();

// Verificar inscripción
if (!$claseModel->alumnoInscrito($idClase, getUsuarioId())) {
    setMensaje('error', 'No estás inscrito en esta clase');
    header('Location: /alerta halcon/alerta halcon/public/alumno/clases.php');
    exit;
}

$clase = $claseModel->obtenerPorId($idClase);
$temas = $temaModel->obtenerPorClase($idClase);

$titulo = $clase['nombre'] . ' - Alerta Halcón';
require_once __DIR__ . '/../../views/layouts/header.php';
?>

<div class="container">
    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title"><?php echo htmlspecialchars($clase['nombre']); ?></h2>
                <p style="color: var(--color-texto-claro);">
                    Docente: <?php echo htmlspecialchars($clase['docente_nombre'] . ' ' . $clase['docente_apellidos']); ?> | 
                    Periodo: <?php echo htmlspecialchars($clase['periodo']); ?>
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="/alerta halcon/alerta halcon/public/alumno/clase_calificaciones.php?id=<?php echo $idClase; ?>" class="btn btn-primario">📊 Mis Calificaciones</a>
                <a href="/alerta halcon/alerta halcon/public/alumno/clases.php" class="btn btn-secundario">← Mis Clases</a>
            </div>
        </div>
        
        <?php if ($clase['descripcion']): ?>
        <p style="padding: 1rem 0; color: var(--color-texto-claro);">
            <?php echo htmlspecialchars($clase['descripcion']); ?>
        </p>
        <?php endif; ?>
    </div>
    
    <!-- Temas y Tareas -->
    <div class="card" style="margin-top: 1.5rem;">
        <h3 class="card-title" style="margin-bottom: 1rem;">Contenido de la Clase</h3>
        
        <?php if (empty($temas)): ?>
        <p style="color: var(--color-texto-claro); padding: 1rem 0;">
            El docente aún no ha agregado contenido a esta clase.
        </p>
        <?php else: ?>
        <div class="temas-acordeon">
            <?php foreach ($temas as $index => $tema): ?>
            <div class="tema-seccion" style="border: 1px solid var(--color-borde); border-radius: var(--radio-borde); margin-bottom: 1rem;">
                <div style="padding: 1rem; background: var(--color-fondo); cursor: pointer;" onclick="toggleTema(<?php echo $tema['id_tema']; ?>)">
                    <h4 style="display: flex; justify-content: space-between; align-items: center;">
                        <span><?php echo ($index + 1) . '. ' . htmlspecialchars($tema['titulo']); ?></span>
                        <span id="icono-<?php echo $tema['id_tema']; ?>">▼</span>
                    </h4>
                    <?php if ($tema['descripcion']): ?>
                    <p style="color: var(--color-texto-claro); font-size: 0.875rem; margin-top: 0.5rem;">
                        <?php echo htmlspecialchars($tema['descripcion']); ?>
                    </p>
                    <?php endif; ?>
                </div>
                
                <div id="contenido-<?php echo $tema['id_tema']; ?>" style="display: none; padding: 1rem; border-top: 1px solid var(--color-borde);">
                    <?php
                    $tareaModel = new Tarea();
                    $tareas = $tareaModel->obtenerPorTema($tema['id_tema']);
                    ?>
                    
                    <?php if (empty($tareas)): ?>
                    <p style="color: var(--color-texto-claro);">No hay tareas en este tema.</p>
                    <?php else: ?>
                    <?php foreach ($tareas as $tarea): ?>
                    <div style="padding: 0.75rem; background: var(--color-blanco); border: 1px solid var(--color-borde); border-radius: var(--radio-borde); margin-bottom: 0.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong><?php echo htmlspecialchars($tarea['titulo']); ?></strong>
                                <?php if ($tarea['fecha_limite']): ?>
                                <span style="font-size: 0.75rem; color: var(--color-texto-claro); margin-left: 0.5rem;">
                                    📅 <?php echo date('d/m/Y H:i', strtotime($tarea['fecha_limite'])); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                            <a href="/alerta halcon/alerta halcon/public/alumno/tarea_ver.php?id=<?php echo $tarea['id_tarea']; ?>" class="btn btn-sm btn-primario">
                                Ver Tarea
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleTema(idTema) {
    var contenido = document.getElementById('contenido-' + idTema);
    var icono = document.getElementById('icono-' + idTema);
    
    if (contenido.style.display === 'none') {
        contenido.style.display = 'block';
        icono.textContent = '▲';
    } else {
        contenido.style.display = 'none';
        icono.textContent = '▼';
    }
}
</script>

<?php require_once __DIR__ . '/../../views/layouts/footer.php'; ?>
