<?php
/**
 * Controlador de Clases - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de clases para docentes
 */

require_once __DIR__ . '/../models/Clase.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../helpers/sesion.php';

class ClaseController {
    private $claseModel;
    private $usuarioModel;

    public function __construct() {
        $this->claseModel = new Clase();
        $this->usuarioModel = new Usuario();
    }

    /**
     * Obtener clases del docente actual
     */
    public function misClases() {
        $idDocente = getUsuarioId();
        return $this->claseModel->obtenerPorDocente($idDocente);
    }

    /**
     * Obtener una clase específica
     */
    public function obtenerClase($idClase) {
        return $this->claseModel->obtenerPorId($idClase);
    }

    /**
     * Crear nueva clase
     */
    public function crear($datos) {
        // Validar campos obligatorios
        if (empty($datos['nombre']) || empty($datos['periodo'])) {
            return ['exito' => false, 'mensaje' => 'El nombre y periodo son obligatorios'];
        }

        $datos['id_docente'] = getUsuarioId();
        $idClase = $this->claseModel->crear($datos);

        if ($idClase) {
            return ['exito' => true, 'mensaje' => 'Clase creada correctamente', 'id_clase' => $idClase];
        }
        return ['exito' => false, 'mensaje' => 'Error al crear la clase'];
    }

    /**
     * Actualizar clase
     */
    public function actualizar($idClase, $datos) {
        // Verificar propiedad
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para editar esta clase'];
        }

        // Validar campos obligatorios
        if (empty($datos['nombre']) || empty($datos['periodo'])) {
            return ['exito' => false, 'mensaje' => 'El nombre y periodo son obligatorios'];
        }

        if ($this->claseModel->actualizar($idClase, $datos)) {
            return ['exito' => true, 'mensaje' => 'Clase actualizada correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al actualizar la clase'];
    }

    /**
     * Eliminar clase
     */
    public function eliminar($idClase) {
        // Verificar propiedad
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para eliminar esta clase'];
        }

        if ($this->claseModel->eliminar($idClase)) {
            return ['exito' => true, 'mensaje' => 'Clase eliminada correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al eliminar la clase'];
    }

    /**
     * Obtener alumnos de una clase
     */
    public function obtenerAlumnos($idClase) {
        // Verificar propiedad
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return [];
        }
        return $this->claseModel->obtenerAlumnos($idClase);
    }

    /**
     * Buscar alumnos para agregar
     */
    public function buscarAlumnos($termino) {
        return $this->usuarioModel->buscarAlumnos($termino);
    }

    /**
     * Obtener todos los alumnos disponibles
     */
    public function obtenerTodosAlumnos() {
        return $this->usuarioModel->obtenerAlumnos();
    }

    /**
     * Agregar alumno a clase
     */
    public function agregarAlumno($idClase, $idAlumno) {
        // Verificar propiedad
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para modificar esta clase'];
        }

        return $this->claseModel->agregarAlumno($idClase, $idAlumno);
    }

    /**
     * Remover alumno de clase
     */
    public function removerAlumno($idClase, $idAlumno) {
        // Verificar propiedad
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para modificar esta clase'];
        }

        if ($this->claseModel->removerAlumno($idClase, $idAlumno)) {
            return ['exito' => true, 'mensaje' => 'Alumno removido correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al remover alumno'];
    }

    /**
     * Verificar si el docente es propietario de la clase
     */
    public function esPropietario($idClase) {
        return $this->claseModel->esPropietario($idClase, getUsuarioId());
    }
}
