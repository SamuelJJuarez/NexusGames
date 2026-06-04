<?php
/**
 * Modelo Plataforma - Acceso a Datos (DAO)
 */

class Plataforma {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todas las plataformas disponibles.
     */
    public function obtenerTodas() {
        $sql = "SELECT * FROM plataformas ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una plataforma específica por ID.
     */
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM plataformas WHERE id_plataforma = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
