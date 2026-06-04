<?php
/**
 * Clase Database - Implementación del patrón de diseño Singleton
 * Gestiona la conexión única a la base de datos utilizando PDO.
 */

class Database {
    private static $instance = null;
    private $conn;

    /**
     * Constructor privado para evitar instanciación directa externa.
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // Usar consultas preparadas reales de MySQL
            ];
            
            $this->conn = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Ocultar detalles técnicos sensibles al usuario final
            error_log("Database Connection Error: " . $e->getMessage());
            die("Error de conexión a la base de datos. Por favor, intente más tarde.");
        }
    }

    /**
     * Retorna la instancia única de Database.
     * 
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retorna la conexión PDO activa.
     * 
     * @return PDO
     */
    public function getConnection() {
        return $this->conn;
    }

    /**
     * Prevenir clonación de la instancia única.
     */
    private function __clone() {}

    /**
     * Prevenir deserialización de la instancia única.
     */
    public function __wakeup() {
        throw new \Exception("Cannot unserialize a singleton.");
    }
}
