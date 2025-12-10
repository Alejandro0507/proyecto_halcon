<?php
/**
 * Modelo Tarea - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de base de datos relacionadas con tareas
 */

require_once __DIR__ . '/../../config/database.php';

class Tarea {
    private $db;
    private $table = 'tareas';

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todas las tareas de un tema
     */
    public function obtenerPorTema($idTema) {
        $sql = "SELECT t.*, 
                (SELECT COUNT(*) FROM archivos_tarea a WHERE a.id_tarea = t.id_tarea) as total_archivos,
                (SELECT COUNT(*) FROM entregas e WHERE e.id_tarea = t.id_tarea) as total_entregas
                FROM {$this->table} t 
                WHERE t.id_tema = :id_tema 
                ORDER BY t.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_tema' => $idTema]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener una tarea por ID
     */
    public function obtenerPorId($idTarea) {
        $sql = "SELECT t.*, te.id_clase, te.titulo as tema_titulo, 
                c.nombre as clase_nombre, c.id_docente
                FROM {$this->table} t
                JOIN temas te ON t.id_tema = te.id_tema
                JOIN clases c ON te.id_clase = c.id_clase
                WHERE t.id_tarea = :id_tarea";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_tarea' => $idTarea]);
        return $stmt->fetch();
    }

    /**
     * Crear nueva tarea
     */
    public function crear($datos) {
        $sql = "INSERT INTO {$this->table} (id_tema, titulo, descripcion, fecha_limite, puntos_max) 
                VALUES (:id_tema, :titulo, :descripcion, :fecha_limite, :puntos_max)";
        $stmt = $this->db->prepare($sql);
        
        $resultado = $stmt->execute([
            'id_tema' => $datos['id_tema'],
            'titulo' => $datos['titulo'],
            'descripcion' => $datos['descripcion'] ?? '',
            'fecha_limite' => $datos['fecha_limite'] ?: null,
            'puntos_max' => $datos['puntos_max'] ?? 100
        ]);

        if ($resultado) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar tarea
     */
    public function actualizar($idTarea, $datos) {
        $sql = "UPDATE {$this->table} 
                SET titulo = :titulo, descripcion = :descripcion, 
                    fecha_limite = :fecha_limite, puntos_max = :puntos_max
                WHERE id_tarea = :id_tarea";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_tarea' => $idTarea,
            'titulo' => $datos['titulo'],
            'descripcion' => $datos['descripcion'] ?? '',
            'fecha_limite' => $datos['fecha_limite'] ?: null,
            'puntos_max' => $datos['puntos_max'] ?? 100
        ]);
    }

    /**
     * Eliminar tarea
     */
    public function eliminar($idTarea) {
        $sql = "DELETE FROM {$this->table} WHERE id_tarea = :id_tarea";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_tarea' => $idTarea]);
    }

    /**
     * Obtener archivos de una tarea
     */
    public function obtenerArchivos($idTarea) {
        $sql = "SELECT * FROM archivos_tarea WHERE id_tarea = :id_tarea ORDER BY created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_tarea' => $idTarea]);
        return $stmt->fetchAll();
    }

    /**
     * Agregar archivo a tarea
     */
    public function agregarArchivo($idTarea, $archivo) {
        $sql = "INSERT INTO archivos_tarea (id_tarea, nombre_original, nombre_storage, ruta, tipo, tamanio) 
                VALUES (:id_tarea, :nombre_original, :nombre_storage, :ruta, :tipo, :tamanio)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_tarea' => $idTarea,
            'nombre_original' => $archivo['nombre_original'],
            'nombre_storage' => $archivo['nombre_storage'],
            'ruta' => $archivo['ruta'],
            'tipo' => $archivo['tipo'],
            'tamanio' => $archivo['tamanio']
        ]);
    }

    /**
     * Eliminar archivo de tarea
     */
    public function eliminarArchivo($idArchivo) {
        // Primero obtener info del archivo
        $sql = "SELECT * FROM archivos_tarea WHERE id_archivo = :id_archivo";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_archivo' => $idArchivo]);
        $archivo = $stmt->fetch();

        if ($archivo) {
            // Eliminar archivo físico
            $rutaCompleta = __DIR__ . '/../../uploads/tareas/' . $archivo['nombre_storage'];
            if (file_exists($rutaCompleta)) {
                unlink($rutaCompleta);
            }

            // Eliminar registro
            $sql = "DELETE FROM archivos_tarea WHERE id_archivo = :id_archivo";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['id_archivo' => $idArchivo]);
        }
        return false;
    }

    /**
     * Obtener tareas pendientes de un alumno en una clase
     */
    public function obtenerTareasPendientesAlumno($idClase, $idAlumno) {
        $sql = "SELECT t.*, te.titulo as tema_titulo,
                (SELECT COUNT(*) FROM entregas e WHERE e.id_tarea = t.id_tarea AND e.id_alumno = :id_alumno) as entregada
                FROM {$this->table} t
                JOIN temas te ON t.id_tema = te.id_tema
                WHERE te.id_clase = :id_clase
                ORDER BY t.fecha_limite ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase, 'id_alumno' => $idAlumno]);
        return $stmt->fetchAll();
    }
}
