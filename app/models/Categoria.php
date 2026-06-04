<?php
/**
 * Modelo Categoria - Acceso a Datos (DAO)
 */

class Categoria {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todas las categorías disponibles.
     */
    public function obtenerTodas() {
        $sql = "SELECT * FROM categorias ORDER BY nombre ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene una categoría específica por ID.
     */
    public function obtenerPorId($id) {
        $sql = "SELECT * FROM categorias WHERE id_categoria = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
