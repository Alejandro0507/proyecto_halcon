<?php
/**
 * Controlador de Temas - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de temas para docentes
 */

require_once __DIR__ . '/../models/Tema.php';
require_once __DIR__ . '/../models/Clase.php';
require_once __DIR__ . '/../helpers/sesion.php';

class TemaController {
    private $temaModel;
    private $claseModel;

    public function __construct() {
        $this->temaModel = new Tema();
        $this->claseModel = new Clase();
    }

    /**
     * Obtener temas de una clase
     */
    public function obtenerTemas($idClase) {
        // Verificar que el docente sea propietario
        if (!$this->claseModel->esPropietario($idClase, getUsuarioId())) {
            return [];
        }
        return $this->temaModel->obtenerPorClase($idClase);
    }

    /**
     * Obtener un tema específico
     */
    public function obtenerTema($idTema) {
        return $this->temaModel->obtenerPorId($idTema);
    }

    /**
     * Crear nuevo tema
     */
    public function crear($datos) {
        // Validar campos obligatorios
        if (empty($datos['titulo']) || empty($datos['id_clase'])) {
            return ['exito' => false, 'mensaje' => 'El título es obligatorio'];
        }

        // Verificar propiedad de la clase
        if (!$this->claseModel->esPropietario($datos['id_clase'], getUsuarioId())) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para agregar temas a esta clase'];
        }

        $idTema = $this->temaModel->crear($datos);

        if ($idTema) {
            return ['exito' => true, 'mensaje' => 'Tema creado correctamente', 'id_tema' => $idTema];
        }
        return ['exito' => false, 'mensaje' => 'Error al crear el tema'];
    }

    /**
     * Actualizar tema
     */
    public function actualizar($idTema, $datos) {
        $tema = $this->temaModel->obtenerPorId($idTema);
        
        if (!$tema || $tema['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para editar este tema'];
        }

        if (empty($datos['titulo'])) {
            return ['exito' => false, 'mensaje' => 'El título es obligatorio'];
        }

        if ($this->temaModel->actualizar($idTema, $datos)) {
            return ['exito' => true, 'mensaje' => 'Tema actualizado correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al actualizar el tema'];
    }

    /**
     * Eliminar tema
     */
    public function eliminar($idTema) {
        $tema = $this->temaModel->obtenerPorId($idTema);
        
        if (!$tema || $tema['id_docente'] != getUsuarioId()) {
            return ['exito' => false, 'mensaje' => 'No tienes permiso para eliminar este tema'];
        }

        if ($this->temaModel->eliminar($idTema)) {
            return ['exito' => true, 'mensaje' => 'Tema eliminado correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al eliminar el tema'];
    }

    /**
     * Verificar si el docente es propietario del tema
     */
    public function esPropietario($idTema) {
        $tema = $this->temaModel->obtenerPorId($idTema);
        return $tema && $tema['id_docente'] == getUsuarioId();
    }
}
