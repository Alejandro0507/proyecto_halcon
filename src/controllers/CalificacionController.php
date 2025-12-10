<?php
/**
 * Controlador de Calificaciones - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de calificaciones finales
 */

require_once __DIR__ . '/../models/CalificacionFinal.php';
require_once __DIR__ . '/../models/Clase.php';
require_once __DIR__ . '/../helpers/sesion.php';

class CalificacionController {
    private $calificacionModel;
    private $claseModel;

    public function __construct() {
        $this->calificacionModel = new CalificacionFinal();
        $this->claseModel = new Clase();
    }

    /**
     * Obtener calificaciones de una clase (para docente)
     */
    public function obtenerCalificacionesClase($idClase) {
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return [];
        }
        return $this->calificacionModel->obtenerPorClase($idClase);
    }

    /**
     * Actualizar calificación final (docente)
     */
    public function actualizarCalificacion($idCalificacion, $calificacion, $estatus) {
        // Validar estatus
        $estatusValidos = ['Acreditada', 'No Acreditada', 'Extraordinario', 'Recursar', 'Pendiente'];
        if (!in_array($estatus, $estatusValidos)) {
            return ['exito' => false, 'mensaje' => 'Estatus no válido'];
        }

        // Validar calificación
        if ($calificacion !== '' && ($calificacion < 0 || $calificacion > 100)) {
            return ['exito' => false, 'mensaje' => 'La calificación debe estar entre 0 y 100'];
        }

        $calificacionFinal = $calificacion !== '' ? $calificacion : null;

        if ($this->calificacionModel->actualizar($idCalificacion, $calificacionFinal, $estatus)) {
            return ['exito' => true, 'mensaje' => 'Calificación actualizada correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al actualizar la calificación'];
    }

    /**
     * Obtener calificaciones del alumno actual
     */
    public function obtenerMisCalificaciones() {
        return $this->calificacionModel->obtenerCalificacionesAlumno(getUsuarioId());
    }

    /**
     * Obtener materiales por liberar del alumno actual
     */
    public function obtenerMisMaterialesPorLiberar() {
        return $this->calificacionModel->obtenerMaterialesPorLiberar(getUsuarioId());
    }

    /**
     * Obtener promedio del alumno actual
     */
    public function obtenerMiPromedio() {
        return $this->calificacionModel->calcularPromedio(getUsuarioId());
    }

    /**
     * Obtener resumen de estatus del alumno actual
     */
    public function obtenerResumenEstatus() {
        return $this->calificacionModel->contarPorEstatus(getUsuarioId());
    }
}
