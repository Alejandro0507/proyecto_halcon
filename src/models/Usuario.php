<?php
/**
 * Modelo Usuario - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * Maneja las operaciones de base de datos relacionadas con usuarios
 */

require_once __DIR__ . '/../../config/database.php';

class Usuario {
    private $db;
    private $table = 'usuarios';

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Buscar usuario por email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email AND activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    /**
     * Buscar usuario por ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id_usuario = :id AND activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Crear nuevo usuario
     */
    public function crear($datos) {
        $sql = "INSERT INTO {$this->table} (email, password, nombre, apellidos, rol) 
                VALUES (:email, :password, :nombre, :apellidos, :rol)";
        $stmt = $this->db->prepare($sql);
        
        $resultado = $stmt->execute([
            'email' => $datos['email'],
            'password' => password_hash($datos['password'], PASSWORD_DEFAULT),
            'nombre' => $datos['nombre'],
            'apellidos' => $datos['apellidos'],
            'rol' => $datos['rol']
        ]);

        if ($resultado) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Verificar credenciales de login
     */
    public function verificarCredenciales($email, $password) {
        $usuario = $this->findByEmail($email);
        
        if ($usuario && password_verify($password, $usuario['password'])) {
            return $usuario;
        }
        return false;
    }

    /**
     * Actualizar datos del usuario
     */
    public function actualizar($id, $datos) {
        $campos = [];
        $valores = ['id' => $id];

        foreach ($datos as $campo => $valor) {
            if ($campo !== 'id_usuario' && $campo !== 'password') {
                $campos[] = "{$campo} = :{$campo}";
                $valores[$campo] = $valor;
            }
        }

        if (empty($campos)) {
            return false;
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $campos) . " WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($valores);
    }

    /**
     * Cambiar contraseña
     */
    public function cambiarPassword($id, $nuevaPassword) {
        $sql = "UPDATE {$this->table} SET password = :password WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'password' => password_hash($nuevaPassword, PASSWORD_DEFAULT)
        ]);
    }

    /**
     * Verificar si el email ya existe
     */
    public function emailExiste($email, $excluirId = null) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
        $valores = ['email' => $email];

        if ($excluirId) {
            $sql .= " AND id_usuario != :id";
            $valores['id'] = $excluirId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($valores);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Obtener todos los alumnos (para que el docente los agregue a clases)
     */
    public function obtenerAlumnos() {
        $sql = "SELECT id_usuario, email, nombre, apellidos 
                FROM {$this->table} 
                WHERE rol = 'alumno' AND activo = 1 
                ORDER BY apellidos, nombre";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Buscar alumnos por término de búsqueda
     */
    public function buscarAlumnos($termino) {
        $sql = "SELECT id_usuario, email, nombre, apellidos 
                FROM {$this->table} 
                WHERE rol = 'alumno' AND activo = 1 
                AND (nombre LIKE :termino OR apellidos LIKE :termino OR email LIKE :termino)
                ORDER BY apellidos, nombre";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['termino' => "%{$termino}%"]);
        return $stmt->fetchAll();
    }
}
