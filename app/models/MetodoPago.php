<?php
/**
 * Modelo MetodoPago - Acceso a Datos (DAO)
 */

class MetodoPago {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todos los métodos de pago activos en el sistema.
     */
    public function obtenerTodos() {
        $sql = "SELECT * FROM metodos_pago ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}
