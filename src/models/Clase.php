<?php
/**
 * Modelo Clase - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de base de datos relacionadas con clases
 */

require_once __DIR__ . '/../../config/database.php';

class Clase {
    private $db;
    private $table = 'clases';

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todas las clases de un docente
     */
    public function obtenerPorDocente($idDocente) {
        $sql = "SELECT c.*, 
                (SELECT COUNT(*) FROM inscripciones i WHERE i.id_clase = c.id_clase) as total_alumnos
                FROM {$this->table} c 
                WHERE c.id_docente = :id_docente 
                ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_docente' => $idDocente]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener una clase por ID
     */
    public function obtenerPorId($idClase) {
        $sql = "SELECT c.*, u.nombre as docente_nombre, u.apellidos as docente_apellidos
                FROM {$this->table} c
                JOIN usuarios u ON c.id_docente = u.id_usuario
                WHERE c.id_clase = :id_clase";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase]);
        return $stmt->fetch();
    }

    /**
     * Crear nueva clase
     */
    public function crear($datos) {
        $sql = "INSERT INTO {$this->table} (id_docente, nombre, descripcion, periodo) 
                VALUES (:id_docente, :nombre, :descripcion, :periodo)";
        $stmt = $this->db->prepare($sql);
        
        $resultado = $stmt->execute([
            'id_docente' => $datos['id_docente'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? '',
            'periodo' => $datos['periodo']
        ]);

        if ($resultado) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar clase
     */
    public function actualizar($idClase, $datos) {
        $sql = "UPDATE {$this->table} 
                SET nombre = :nombre, descripcion = :descripcion, periodo = :periodo, activa = :activa
                WHERE id_clase = :id_clase";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_clase' => $idClase,
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'] ?? '',
            'periodo' => $datos['periodo'],
            'activa' => $datos['activa'] ?? 1
        ]);
    }

    /**
     * Eliminar clase
     */
    public function eliminar($idClase) {
        $sql = "DELETE FROM {$this->table} WHERE id_clase = :id_clase";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_clase' => $idClase]);
    }

    /**
     * Verificar si el docente es dueño de la clase
     */
    public function esPropietario($idClase, $idDocente) {
        $sql = "SELECT COUNT(*) FROM {$this->table} 
                WHERE id_clase = :id_clase AND id_docente = :id_docente";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_clase' => $idClase,
            'id_docente' => $idDocente
        ]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Obtener alumnos inscritos en una clase
     */
    public function obtenerAlumnos($idClase) {
        $sql = "SELECT u.id_usuario, u.email, u.nombre, u.apellidos, i.fecha_inscripcion, i.id_inscripcion
                FROM inscripciones i
                JOIN usuarios u ON i.id_alumno = u.id_usuario
                WHERE i.id_clase = :id_clase
                ORDER BY u.apellidos, u.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase]);
        return $stmt->fetchAll();
    }

    /**
     * Agregar alumno a la clase
     */
    public function agregarAlumno($idClase, $idAlumno) {
        // Verificar si ya está inscrito
        $sql = "SELECT COUNT(*) FROM inscripciones 
                WHERE id_clase = :id_clase AND id_alumno = :id_alumno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        
        if ($stmt->fetchColumn() > 0) {
            return ['exito' => false, 'mensaje' => 'El alumno ya está inscrito en esta clase'];
        }

        $sql = "INSERT INTO inscripciones (id_clase, id_alumno) VALUES (:id_clase, :id_alumno)";
        $stmt = $this->db->prepare($sql);
        $resultado = $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);

        if ($resultado) {
            // Crear registro de calificación final pendiente
            $idInscripcion = $this->db->lastInsertId();
            $sql = "INSERT INTO calificaciones_finales (id_inscripcion) VALUES (:id_inscripcion)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id_inscripcion' => $idInscripcion]);
            
            return ['exito' => true, 'mensaje' => 'Alumno agregado correctamente'];
        }
        return ['exito' => false, 'mensaje' => 'Error al agregar alumno'];
    }

    /**
     * Remover alumno de la clase
     */
    public function removerAlumno($idClase, $idAlumno) {
        $sql = "DELETE FROM inscripciones WHERE id_clase = :id_clase AND id_alumno = :id_alumno";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
    }

    /**
     * Obtener clases en las que está inscrito un alumno
     */
    public function obtenerClasesAlumno($idAlumno) {
        $sql = "SELECT c.*, u.nombre as docente_nombre, u.apellidos as docente_apellidos,
                i.fecha_inscripcion
                FROM {$this->table} c
                JOIN inscripciones i ON c.id_clase = i.id_clase
                JOIN usuarios u ON c.id_docente = u.id_usuario
                WHERE i.id_alumno = :id_alumno AND c.activa = 1
                ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_alumno' => $idAlumno]);
        return $stmt->fetchAll();
    }

    /**
     * Verificar si alumno está inscrito en la clase
     */
    public function alumnoInscrito($idClase, $idAlumno) {
        $sql = "SELECT COUNT(*) FROM inscripciones 
                WHERE id_clase = :id_clase AND id_alumno = :id_alumno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        return $stmt->fetchColumn() > 0;
    }
}
