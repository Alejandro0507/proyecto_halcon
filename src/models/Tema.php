<?php
/**
 * Modelo Tema - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de base de datos relacionadas con temas
 */

require_once __DIR__ . '/../../config/database.php';

class Tema {
    private $db;
    private $table = 'temas';

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtener todos los temas de una clase
     */
    public function obtenerPorClase($idClase) {
        $sql = "SELECT t.*, 
                (SELECT COUNT(*) FROM tareas ta WHERE ta.id_tema = t.id_tema) as total_tareas
                FROM {$this->table} t 
                WHERE t.id_clase = :id_clase 
                ORDER BY t.orden ASC, t.created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $idClase]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener un tema por ID
     */
    public function obtenerPorId($idTema) {
        $sql = "SELECT t.*, c.id_docente, c.nombre as clase_nombre
                FROM {$this->table} t
                JOIN clases c ON t.id_clase = c.id_clase
                WHERE t.id_tema = :id_tema";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_tema' => $idTema]);
        return $stmt->fetch();
    }

    /**
     * Crear nuevo tema
     */
    public function crear($datos) {
        // Obtener el orden máximo actual
        $sql = "SELECT COALESCE(MAX(orden), 0) + 1 FROM {$this->table} WHERE id_clase = :id_clase";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_clase' => $datos['id_clase']]);
        $orden = $stmt->fetchColumn();

        $sql = "INSERT INTO {$this->table} (id_clase, titulo, descripcion, orden) 
                VALUES (:id_clase, :titulo, :descripcion, :orden)";
        $stmt = $this->db->prepare($sql);
        
        $resultado = $stmt->execute([
            'id_clase' => $datos['id_clase'],
            'titulo' => $datos['titulo'],
            'descripcion' => $datos['descripcion'] ?? '',
            'orden' => $orden
        ]);

        if ($resultado) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Actualizar tema
     */
    public function actualizar($idTema, $datos) {
        $sql = "UPDATE {$this->table} 
                SET titulo = :titulo, descripcion = :descripcion
                WHERE id_tema = :id_tema";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_tema' => $idTema,
            'titulo' => $datos['titulo'],
            'descripcion' => $datos['descripcion'] ?? ''
        ]);
    }

    /**
     * Eliminar tema
     */
    public function eliminar($idTema) {
        $sql = "DELETE FROM {$this->table} WHERE id_tema = :id_tema";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_tema' => $idTema]);
    }

    /**
     * Cambiar orden del tema
     */
    public function cambiarOrden($idTema, $nuevoOrden) {
        $sql = "UPDATE {$this->table} SET orden = :orden WHERE id_tema = :id_tema";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_tema' => $idTema, 'orden' => $nuevoOrden]);
    }
}
