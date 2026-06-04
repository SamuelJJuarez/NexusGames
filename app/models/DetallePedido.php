<?php
/**
 * Modelo DetallePedido - Acceso a Datos (DAO)
 */

class DetallePedido {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene todos los artículos e información de precios asociados a un pedido específico.
     */
    public function obtenerPorPedido($id_pedido) {
        $sql = "SELECT dp.*, p.nombre as producto_nombre, plat.nombre as plataforma_nombre,
                       (SELECT nombre_archivo FROM imagenes_producto WHERE id_producto = p.id_producto AND principal = 1 LIMIT 1) as imagen_principal
                FROM detalle_pedido dp
                JOIN productos p ON dp.id_producto = p.id_producto
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE dp.id_pedido = :id_pedido";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_pedido' => $id_pedido]);
        return $stmt->fetchAll();
    }
}
