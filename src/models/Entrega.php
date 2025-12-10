<?php
/**
 * Modelo Entrega - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de base de datos relacionadas con entregas de alumnos
 */

require_once __DIR__ . '/../../config/database.php';

class Entrega {
    private $db;
    private $table = 'entregas';

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todas las entregas de una tarea
     */
    public function obtenerPorTarea($idTarea) {
        $sql = "SELECT e.*, u.nombre, u.apellidos, u.email,
                (SELECT COUNT(*) FROM archivos_entrega ae WHERE ae.id_entrega = e.id_entrega) as total_archivos
                FROM {$this->table} e
                JOIN usuarios u ON e.id_alumno = u.id_usuario
                WHERE e.id_tarea = :id_tarea
                ORDER BY e.fecha_entrega DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_tarea' => $idTarea]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener entrega por ID
     */
    public function obtenerPorId($idEntrega) {
        $sql = "SELECT e.*, u.nombre, u.apellidos, u.email,
                t.titulo as tarea_titulo, t.puntos_max, t.id_tema,
                te.id_clase, c.id_docente
                FROM {$this->table} e
                JOIN usuarios u ON e.id_alumno = u.id_usuario
                JOIN tareas t ON e.id_tarea = t.id_tarea
                JOIN temas te ON t.id_tema = te.id_tema
                JOIN clases c ON te.id_clase = c.id_clase
                WHERE e.id_entrega = :id_entrega";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_entrega' => $idEntrega]);
        return $stmt->fetch();
    }

    /**
     * Obtener entrega de un alumno en una tarea específica
     */
    public function obtenerEntregaAlumno($idTarea, $idAlumno) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE id_tarea = :id_tarea AND id_alumno = :id_alumno";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_tarea' => $idTarea, 'id_alumno' => $idAlumno]);
        return $stmt->fetch();
    }

    /**
     * Crear o actualizar entrega
     */
    public function crearOActualizar($idTarea, $idAlumno, $tarde = false) {
        $entregaExistente = $this->obtenerEntregaAlumno($idTarea, $idAlumno);
        
        if ($entregaExistente) {
            // Actualizar fecha de entrega
            $sql = "UPDATE {$this->table} 
                    SET fecha_entrega = CURRENT_TIMESTAMP, estatus = :estatus
                    WHERE id_entrega = :id_entrega";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_entrega' => $entregaExistente['id_entrega'],
                'estatus' => $tarde ? 'tarde' : 'entregada'
            ]);
            return $entregaExistente['id_entrega'];
        } else {
            // Crear nueva entrega
            $sql = "INSERT INTO {$this->table} (id_tarea, id_alumno, estatus) 
                    VALUES (:id_tarea, :id_alumno, :estatus)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_tarea' => $idTarea,
                'id_alumno' => $idAlumno,
                'estatus' => $tarde ? 'tarde' : 'entregada'
            ]);
            return $this->db->lastInsertId();
        }
    }

    /**
     * Calificar entrega
     */
    public function calificar($idEntrega, $calificacion, $comentario = '') {
        $sql = "UPDATE {$this->table} 
                SET calificacion = :calificacion, comentario_docente = :comentario, estatus = 'calificada'
                WHERE id_entrega = :id_entrega";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_entrega' => $idEntrega,
            'calificacion' => $calificacion,
            'comentario' => $comentario
        ]);
    }

    /**
     * Obtener archivos de una entrega
     */
    public function obtenerArchivos($idEntrega) {
        $sql = "SELECT * FROM archivos_entrega WHERE id_entrega = :id_entrega ORDER BY created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_entrega' => $idEntrega]);
        return $stmt->fetchAll();
    }

    /**
     * Agregar archivo a entrega
     */
    public function agregarArchivo($idEntrega, $archivo) {
        $sql = "INSERT INTO archivos_entrega (id_entrega, nombre_original, nombre_storage, ruta, tipo, tamanio) 
                VALUES (:id_entrega, :nombre_original, :nombre_storage, :ruta, :tipo, :tamanio)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_entrega' => $idEntrega,
            'nombre_original' => $archivo['nombre_original'],
            'nombre_storage' => $archivo['nombre_storage'],
            'ruta' => $archivo['ruta'],
            'tipo' => $archivo['tipo'],
            'tamanio' => $archivo['tamanio']
        ]);
    }

    /**
     * Eliminar archivo de entrega
     */
    public function eliminarArchivo($idArchivo) {
        $sql = "SELECT * FROM archivos_entrega WHERE id_archivo = :id_archivo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_archivo' => $idArchivo]);
        $archivo = $stmt->fetch();

        if ($archivo) {
            $rutaCompleta = __DIR__ . '/../../uploads/entregas/' . $archivo['nombre_storage'];
            if (file_exists($rutaCompleta)) {
                unlink($rutaCompleta);
            }

            $sql = "DELETE FROM archivos_entrega WHERE id_archivo = :id_archivo";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id_archivo' => $idArchivo]);
        }
        return false;
    }

    /**
     * Eliminar todos los archivos de una entrega
     */
    public function eliminarArchivosEntrega($idEntrega) {
        $archivos = $this->obtenerArchivos($idEntrega);
        foreach ($archivos as $archivo) {
            $this->eliminarArchivo($archivo['id_archivo']);
        }
    }

    /**
     * Contar archivos de una entrega
     */
    public function contarArchivos($idEntrega) {
        $sql = "SELECT COUNT(*) FROM archivos_entrega WHERE id_entrega = :id_entrega";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_entrega' => $idEntrega]);
        return $stmt->fetchColumn();
    }

    /**
     * Obtener entregas de un alumno en una clase
     */
    public function obtenerEntregasAlumnoClase($idClase, $idAlumno) {
        $sql = "SELECT e.*, t.titulo as tarea_titulo, t.puntos_max, t.fecha_limite,
                te.titulo as tema_titulo
                FROM {$this->table} e
                JOIN tareas t ON e.id_tarea = t.id_tarea
                JOIN temas te ON t.id_tema = te.id_tema
                WHERE te.id_clase = :id_clase AND e.id_alumno = :id_alumno
                ORDER BY e.fecha_entrega DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener resumen de calificaciones de tareas de un alumno en una clase
     * Incluye tareas no entregadas
     */
    public function obtenerResumenCalificacionesClase($idClase, $idAlumno) {
        $sql = "SELECT 
                    t.id_tarea,
                    t.titulo as tarea_titulo,
                    t.puntos_max,
                    t.fecha_limite,
                    te.titulo as tema_titulo,
                    e.id_entrega,
                    e.fecha_entrega,
                    e.calificacion,
                    e.estatus as estatus_entrega,
                    e.comentario_docente,
                    CASE 
                        WHEN e.id_entrega IS NULL AND t.fecha_limite < NOW() THEN 'vencida'
                        WHEN e.id_entrega IS NULL THEN 'pendiente'
                        ELSE e.estatus
                    END as estado
                FROM tareas t
                JOIN temas te ON t.id_tema = te.id_tema
                LEFT JOIN entregas e ON t.id_tarea = e.id_tarea AND e.id_alumno = :id_alumno
                WHERE te.id_clase = :id_clase
                ORDER BY te.orden, t.created_at";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        return $stmt->fetchAll();
    }

    /**
     * Calcular promedio de calificaciones de un alumno en una clase
     */
    public function calcularPromedioClase($idClase, $idAlumno) {
        $sql = "SELECT 
                    SUM(e.calificacion) as puntos_obtenidos,
                    SUM(t.puntos_max) as puntos_totales,
                    COUNT(e.id_entrega) as tareas_calificadas
                FROM tareas t
                JOIN temas te ON t.id_tema = te.id_tema
                LEFT JOIN entregas e ON t.id_tarea = e.id_tarea 
                    AND e.id_alumno = :id_alumno 
                    AND e.calificacion IS NOT NULL
                WHERE te.id_clase = :id_clase";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        return $stmt->fetch();
    }
}
