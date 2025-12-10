<?php
/**
 * Controlador de Entregas - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de entregas para docentes y alumnos
 */

require_once __DIR__ . '/../models/Entrega.php';
require_once __DIR__ . '/../models/Tarea.php';
require_once __DIR__ . '/../helpers/sesion.php';

class EntregaController {
    private $entregaModel;
    private $tareaModel;

    private $maxArchivos = 5;
    private $maxTamanio = 10485760; // 10MB

    public function __construct() {
        $this->entregaModel = new Entrega();
        $this->tareaModel = new Tarea();
    }

    /**
     * Obtener entregas de una tarea (para docente)
     */
    public function obtenerEntregasTarea($idTarea) {
        return $this->entregaModel->obtenerPorTarea($idTarea);
    }

    /**
     * Obtener una entrega específica
     */
    public function obtenerEntrega($idEntrega) {
        return $this->entregaModel->obtenerPorId($idEntrega);
    }

    /**
     * Obtener archivos de una entrega
     */
    public function obtenerArchivos($idEntrega) {
        return $this->entregaModel->obtenerArchivos($idEntrega);
    }

    /**
     * Calificar entrega (docente)
     */
    public function calificar($idEntrega, $calificacion, $comentario = '') {
        $entrega = $this->entregaModel->obtenerPorId($idEntrega);
        
        if (!$entrega || $entrega['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para calificar esta entrega'];
        }

        if ($calificacion < 0 || $calificacion > $entrega['puntos_max']) {
            return ['exito' => false, 'mensaje' => 'La calificación debe estar entre 0 y ' . $entrega['puntos_max']];
        }

        if ($this->entregaModel->calificar($idEntrega, $calificacion, $comentario)) {
            return ['exito' => true, 'mensaje' => 'Entrega calificada correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al calificar la entrega'];
    }

    /**
     * Entregar tarea (alumno)
     */
    public function entregarTarea($idTarea, $archivos) {
        $tarea = $this->tareaModel->obtenerPorId($idTarea);
        
        if (!$tarea) {
            return ['exito' => false, 'mensaje' => 'Tarea no encontrada'];
        }

        // Verificar si está inscrito en la clase
        require_once __DIR__ . '/../models/Clase.php';
        $claseModel = new Clase();
        if (!$claseModel->alumnoInscrito($tarea['id_clase'], getUsuarioId())) {
            return ['exito' => false, 'mensaje' => 'No estás inscrito en esta clase'];
        }

        // Verificar si es entrega tardía
        $tarde = false;
        if ($tarea['fecha_limite'] && strtotime($tarea['fecha_limite']) < time()) {
            $tarde = true;
        }

        // Crear o actualizar entrega
        $idEntrega = $this->entregaModel->crearOActualizar($idTarea, getUsuarioId(), $tarde);

        if (!$idEntrega) {
            return ['exito' => false, 'mensaje' => 'Error al crear la entrega'];
        }

        // Eliminar archivos anteriores si es re-entrega
        $this->entregaModel->eliminarArchivosEntrega($idEntrega);

        // Subir nuevos archivos
        $archivosSubidos = 0;
        foreach ($archivos['name'] as $index => $nombre) {
            if (empty($nombre)) continue;
            if ($archivosSubidos >= $this->maxArchivos) break;

            $archivo = [
                'name' => $archivos['name'][$index],
                'type' => $archivos['type'][$index],
                'tmp_name' => $archivos['tmp_name'][$index],
                'error' => $archivos['error'][$index],
                'size' => $archivos['size'][$index]
            ];

            if ($archivo['error'] !== UPLOAD_ERR_OK) continue;
            if ($archivo['size'] > $this->maxTamanio) continue;

            $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
            $nombreStorage = uniqid('entrega_') . '_' . time() . '.' . $extension;
            $rutaDestino = __DIR__ . '/../../uploads/entregas/' . $nombreStorage;

            if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
                $datosArchivo = [
                    'nombre_original' => $archivo['name'],
                    'nombre_storage' => $nombreStorage,
                    'ruta' => 'uploads/entregas/' . $nombreStorage,
                    'tipo' => $archivo['type'],
                    'tamanio' => $archivo['size']
                ];
                $this->entregaModel->agregarArchivo($idEntrega, $datosArchivo);
                $archivosSubidos++;
            }
        }

        if ($archivosSubidos > 0) {
            $mensaje = $tarde ? 'Tarea entregada (fuera de tiempo)' : 'Tarea entregada correctamente';
            return ['exito' => true, 'mensaje' => $mensaje];
        }

        return ['exito' => false, 'mensaje' => 'No se pudieron subir los archivos'];
    }

    /**
     * Obtener entrega del alumno actual en una tarea
     */
    public function obtenerMiEntrega($idTarea) {
        return $this->entregaModel->obtenerEntregaAlumno($idTarea, getUsuarioId());
    }

    /**
     * Verificar si el docente es propietario de la entrega
     */
    public function esPropietarioDocente($idEntrega) {
        $entrega = $this->entregaModel->obtenerPorId($idEntrega);
        return $entrega && $entrega['id_docente'] == getUsuarioId();
    }
}
