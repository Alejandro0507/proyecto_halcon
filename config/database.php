<?php
/**
 * Configuración de Base de Datos - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 * 
 * INSTRUCCIONES:
 * 1. Copiar este archivo como 'database.php'
 * 2. Modificar las credenciales según tu entorno
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'alerta_halcon');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Clase para manejar la conexión a la base de datos
 * Utiliza PDO para mayor seguridad
 */
class Database {
    private static $instance = null;
    private $connection;

    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    /**
     * Obtener instancia única de la conexión (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Obtener la conexión PDO
     */
    public function getConnection() {
        return $this->connection;
    }

    /**
     * Evitar clonación del objeto
     */
    private function __clone() {}
}

/**
 * Función helper para obtener la conexión rápidamente
 */
function getDB() {
    return Database::getInstance()->getConnection();
}
