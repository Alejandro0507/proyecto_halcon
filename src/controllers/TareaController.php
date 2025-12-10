<?php
/**
 * Controlador de Tareas - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de tareas para docentes
 */

require_once __DIR__ . '/../models/Tarea.php';
require_once __DIR__ . '/../models/Tema.php';
require_once __DIR__ . '/../helpers/sesion.php';

class TareaController {
    private $tareaModel;
    private $temaModel;

    // Configuración de archivos
    private $maxArchivos = 5;
    private $maxTamanio = 10485760; // 10MB en bytes
    private $tiposPermitidos = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'text/plain',
        'image/jpeg',
        'image/png',
        'application/zip',
        'application/x-rar-compressed',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation'
    ];

    public function __construct() {
        $this->tareaModel = new Tarea();
        $this->temaModel = new Tema();
    }

    /**
     * Obtener tareas de un tema
     */
    public function obtenerTareas($idTema) {
        return $this->tareaModel->obtenerPorTema($idTema);
    }

    /**
     * Obtener una tarea específica
     */
    public function obtenerTarea($idTarea) {
        return $this->tareaModel->obtenerPorId($idTarea);
    }

    /**
     * Obtener archivos de una tarea
     */
    public function obtenerArchivos($idTarea) {
        return $this->tareaModel->obtenerArchivos($idTarea);
    }

    /**
     * Crear nueva tarea
     */
    public function crear($datos) {
        // Validar campos obligatorios
        if (empty($datos['titulo']) || empty($datos['id_tema'])) {
            return ['exito' => false, 'mensaje' => 'El título es obligatorio'];
        }

        // Verificar propiedad del tema
        $tema = $this->temaModel->obtenerPorId($datos['id_tema']);
        if (!$tema || $tema['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para agregar tareas a este tema'];
        }

        $idTarea = $this->tareaModel->crear($datos);

        if ($idTarea) {
            return ['exito' => true, 'mensaje' => 'Tarea creada correctamente', 'id_tarea' => $idTarea];
        }
        return ['exito' => false, 'mensaje' => 'Error al crear la tarea'];
    }

    /**
     * Actualizar tarea
     */
    public function actualizar($idTarea, $datos) {
        $tarea = $this->tareaModel->obtenerPorId($idTarea);
        
        if (!$tarea || $tarea['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para editar esta tarea'];
        }

        if (empty($datos['titulo'])) {
            return ['exito' => false, 'mensaje' => 'El título es obligatorio'];
        }

        if ($this->tareaModel->actualizar($idTarea, $datos)) {
            return ['exito' => true, 'mensaje' => 'Tarea actualizada correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al actualizar la tarea'];
    }

    /**
     * Eliminar tarea
     */
    public function eliminar($idTarea) {
        $tarea = $this->tareaModel->obtenerPorId($idTarea);
        
        if (!$tarea || $tarea['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para eliminar esta tarea'];
        }

        // Eliminar archivos asociados
        $archivos = $this->tareaModel->obtenerArchivos($idTarea);
        foreach ($archivos as $archivo) {
            $this->tareaModel->eliminarArchivo($archivo['id_archivo']);
        }

        if ($this->tareaModel->eliminar($idTarea)) {
            return ['exito' => true, 'mensaje' => 'Tarea eliminada correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al eliminar la tarea'];
    }

    /**
     * Subir archivo a tarea
     */
    public function subirArchivo($idTarea, $archivo) {
        $tarea = $this->tareaModel->obtenerPorId($idTarea);
        
        if (!$tarea || $tarea['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para agregar archivos a esta tarea'];
        }

        // Verificar cantidad de archivos
        $archivosActuales = $this->tareaModel->obtenerArchivos($idTarea);
        if (count($archivosActuales) >= $this->maxArchivos) {
            return ['exito' => false, 'mensaje' => 'Se ha alcanzado el límite de archivos'];
        }

        // Validar archivo
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return ['exito' => false, 'mensaje' => 'Error al subir el archivo'];
        }

        if ($archivo['size'] > $this->maxTamanio) {
            return ['exito' => false, 'mensaje' => 'El archivo excede el tamaño máximo de 10MB'];
        }

        // Generar nombre único
        $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
        $nombreStorage = uniqid('tarea_') . '_' . time() . '.' . $extension;
        $rutaDestino = __DIR__ . '/../../uploads/tareas/' . $nombreStorage;

        if (move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            $datosArchivo = [
                'nombre_original' => $archivo['name'],
                'nombre_storage' => $nombreStorage,
                'ruta' => 'uploads/tareas/' . $nombreStorage,
                'tipo' => $archivo['type'],
                'tamanio' => $archivo['size']
            ];

            if ($this->tareaModel->agregarArchivo($idTarea, $datosArchivo)) {
                return ['exito' => true, 'mensaje' => 'Archivo subido correctamente'];
            }
        }

        return ['exito' => false, 'mensaje' => 'Error al guardar el archivo'];
    }

    /**
     * Eliminar archivo de tarea
     */
    public function eliminarArchivo($idArchivo, $idTarea) {
        $tarea = $this->tareaModel->obtenerPorId($idTarea);
        
        if (!$tarea || $tarea['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para eliminar archivos de esta tarea'];
        }

        if ($this->tareaModel->eliminarArchivo($idArchivo)) {
            return ['exito' => true, 'mensaje' => 'Archivo eliminado correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al eliminar el archivo'];
    }

    /**
     * Verificar si el docente es propietario de la tarea
     */
    public function esPropietario($idTarea) {
        $tarea = $this->tareaModel->obtenerPorId($idTarea);
        return $tarea && $tarea['id_docente'] == getUsuarioId();
    }
}
