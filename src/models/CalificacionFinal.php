<?php
/**
 * Modelo CalificacionFinal - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de calificaciones finales por clase
 */

require_once __DIR__ . '/../../config/database.php';

class CalificacionFinal {
    private $db;
    private $table = 'calificaciones_finales';

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener calificaciones finales de una clase
     */
    public function obtenerPorClase($idClase) {
        $sql = "SELECT cf.*, i.id_alumno, u.nombre, u.apellidos, u.email
                FROM {$this->table} cf
                JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
                JOIN usuarios u ON i.id_alumno = u.id_usuario
                WHERE i.id_clase = :id_clase
                ORDER BY u.apellidos, u.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener calificación final de un alumno en una clase
     */
    public function obtenerPorAlumnoClase($idClase, $idAlumno) {
        $sql = "SELECT cf.*, i.id_alumno
                FROM {$this->table} cf
                JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
                WHERE i.id_clase = :id_clase AND i.id_alumno = :id_alumno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        return $stmt->fetch();
    }

    /**
     * Actualizar calificación final
     */
    public function actualizar($idCalificacion, $calificacion, $estatus) {
        $sql = "UPDATE {$this->table} 
                SET calificacion_final = :calificacion, estatus = :estatus
                WHERE id_calificacion = :id_calificacion";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_calificacion' => $idCalificacion,
            'calificacion' => $calificacion,
            'estatus' => $estatus
        ]);
    }

    /**
     * Obtener todas las calificaciones de un alumno
     */
    public function obtenerCalificacionesAlumno($idAlumno) {
        $sql = "SELECT cf.*, c.nombre as clase_nombre, c.periodo,
                u.nombre as docente_nombre, u.apellidos as docente_apellidos
                FROM {$this->table} cf
                JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
                JOIN clases c ON i.id_clase = c.id_clase
                JOIN usuarios u ON c.id_docente = u.id_usuario
                WHERE i.id_alumno = :id_alumno
                ORDER BY c.periodo DESC, c.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_alumno' => $idAlumno]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener materiales por liberar (materias no acreditadas)
     */
    public function obtenerMaterialesPorLiberar($idAlumno) {
        $sql = "SELECT cf.*, c.nombre as clase_nombre, c.periodo,
                u.nombre as docente_nombre, u.apellidos as docente_apellidos
                FROM {$this->table} cf
                JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
                JOIN clases c ON i.id_clase = c.id_clase
                JOIN usuarios u ON c.id_docente = u.id_usuario
                WHERE i.id_alumno = :id_alumno 
                AND cf.estatus IN ('No Acreditada', 'Extraordinario', 'Recursar')
                ORDER BY c.periodo DESC, c.nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_alumno' => $idAlumno]);
        return $stmt->fetchAll();
    }

    /**
     * Calcular promedio de un alumno
     */
    public function calcularPromedio($idAlumno) {
        $sql = "SELECT AVG(cf.calificacion_final) as promedio
                FROM {$this->table} cf
                JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
                WHERE i.id_alumno = :id_alumno 
                AND cf.calificacion_final IS NOT NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_alumno' => $idAlumno]);
        $resultado = $stmt->fetch();
        return $resultado['promedio'] ? round($resultado['promedio'], 2) : null;
    }

    /**
     * Contar materias por estatus
     */
    public function contarPorEstatus($idAlumno) {
        $sql = "SELECT cf.estatus, COUNT(*) as total
                FROM {$this->table} cf
                JOIN inscripciones i ON cf.id_inscripcion = i.id_inscripcion
                WHERE i.id_alumno = :id_alumno
                GROUP BY cf.estatus";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_alumno' => $idAlumno]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
