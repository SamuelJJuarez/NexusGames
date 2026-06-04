<?php
/**
 * Modelo Carrito - Acceso a Datos (DAO)
 */

class Carrito {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene o crea la cabecera del carrito de un usuario.
     */
    public function obtenerOCrearCarrito($id_usuario) {
        // Buscar si ya existe
        $sql = "SELECT id_carrito FROM carritos WHERE id_usuario = :id_usuario LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_usuario' => $id_usuario]);
        $row = $stmt->fetch();

        if ($row) {
            return (int)$row['id_carrito'];
        }

        // Si no existe, crear uno nuevo
        $sqlInsert = "INSERT INTO carritos (id_usuario) VALUES (:id_usuario)";
        $stmtInsert = $this->db->prepare($sqlInsert);
        $stmtInsert->execute(['id_usuario' => $id_usuario]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Obtiene los productos en el carrito con detalles de producto e imagen principal.
     */
    public function obtenerDetalles($id_usuario) {
        $id_carrito = $this->obtenerOCrearCarrito($id_usuario);

        $sql = "SELECT dc.*, p.nombre, p.precio, p.stock,
                       (SELECT nombre_archivo FROM imagenes_producto WHERE id_producto = p.id_producto AND principal = 1 LIMIT 1) as imagen_principal
                FROM detalle_carrito dc
                JOIN productos p ON dc.id_producto = p.id_producto
                WHERE dc.id_carrito = :id_carrito";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_carrito' => $id_carrito]);
        return $stmt->fetchAll();
    }

    /**
     * Agrega un producto al carrito o incrementa la cantidad si ya existe.
     */
    public function agregarProducto($id_usuario, $id_producto, $cantidad) {
        $id_carrito = $this->obtenerOCrearCarrito($id_usuario);
        
        // Obtener precio actual y stock del producto
        $sqlProd = "SELECT precio, stock FROM productos WHERE id_producto = :id_producto LIMIT 1";
        $stmtProd = $this->db->prepare($sqlProd);
        $stmtProd->execute(['id_producto' => $id_producto]);
        $prod = $stmtProd->fetch();

        if (!$prod) {
            return false; // El producto no existe
        }

        $precio = floatval($prod['precio']);
        $stock = intval($prod['stock']);

        // Buscar si ya existe el producto en el carrito
        $sqlDet = "SELECT id_detalle, cantidad FROM detalle_carrito 
                   WHERE id_carrito = :id_carrito AND id_producto = :id_producto LIMIT 1";
        $stmtDet = $this->db->prepare($sqlDet);
        $stmtDet->execute([
            'id_carrito'  => $id_carrito,
            'id_producto' => $id_producto
        ]);
        $det = $stmtDet->fetch();

        if ($det) {
            // Ya existe, calcular nueva cantidad
            $nuevaCantidad = intval($det['cantidad']) + intval($cantidad);
            
            // Validar no superar el stock
            if ($nuevaCantidad > $stock) {
                $nuevaCantidad = $stock;
            }

            if ($nuevaCantidad <= 0) {
                return $this->eliminarProducto($id_usuario, $id_producto);
            }

            $subtotal = $nuevaCantidad * $precio;

            $sqlUpdate = "UPDATE detalle_carrito 
                          SET cantidad = :cantidad, subtotal = :subtotal 
                          WHERE id_detalle = :id_detalle";
            $stmtUpdate = $this->db->prepare($sqlUpdate);
            return $stmtUpdate->execute([
                'cantidad'   => $nuevaCantidad,
                'subtotal'   => $subtotal,
                'id_detalle' => $det['id_detalle']
            ]);
        } else {
            // No existe, insertar nuevo
            if ($cantidad > $stock) {
                $cantidad = $stock; // Ajustar al stock máximo disponible
            }

            if ($cantidad <= 0) {
                return false;
            }

            $subtotal = $cantidad * $precio;

            $sqlInsert = "INSERT INTO detalle_carrito (id_carrito, id_producto, cantidad, subtotal) 
                          VALUES (:id_carrito, :id_producto, :cantidad, :subtotal)";
            $stmtInsert = $this->db->prepare($sqlInsert);
            return $stmtInsert->execute([
                'id_carrito'  => $id_carrito,
                'id_producto' => $id_producto,
                'cantidad'    => $cantidad,
                'subtotal'    => $subtotal
            ]);
        }
    }

    /**
     * Actualiza la cantidad exacta de un producto en el carrito.
     */
    public function actualizarCantidad($id_usuario, $id_producto, $cantidad) {
        $id_carrito = $this->obtenerOCrearCarrito($id_usuario);
        
        $sqlProd = "SELECT precio, stock FROM productos WHERE id_producto = :id_producto LIMIT 1";
        $stmtProd = $this->db->prepare($sqlProd);
        $stmtProd->execute(['id_producto' => $id_producto]);
        $prod = $stmtProd->fetch();

        if (!$prod) {
            return false;
        }

        $precio = floatval($prod['precio']);
        $stock = intval($prod['stock']);

        if ($cantidad > $stock) {
            $cantidad = $stock; // Limitar al stock real
        }

        if ($cantidad <= 0) {
            return $this->eliminarProducto($id_usuario, $id_producto);
        }

        $subtotal = $cantidad * $precio;

        $sql = "UPDATE detalle_carrito 
                SET cantidad = :cantidad, subtotal = :subtotal 
                WHERE id_carrito = :id_carrito AND id_producto = :id_producto";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'cantidad'    => $cantidad,
            'subtotal'    => $subtotal,
            'id_carrito'  => $id_carrito,
            'id_producto' => $id_producto
        ]);
    }

    /**
     * Elimina un producto del carrito.
     */
    public function eliminarProducto($id_usuario, $id_producto) {
        $id_carrito = $this->obtenerOCrearCarrito($id_usuario);

        $sql = "DELETE FROM detalle_carrito WHERE id_carrito = :id_carrito AND id_producto = :id_producto";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_carrito'  => $id_carrito,
            'id_producto' => $id_producto
        ]);
    }

    /**
     * Elimina por completo el carrito de compras de un usuario (cabecera y detalles).
     */
    public function vaciarCarrito($id_usuario) {
        $id_carrito = $this->obtenerOCrearCarrito($id_usuario);
        
        // Al eliminar el carrito cabecera, la restricción ON DELETE CASCADE limpia los detalles
        $sql = "DELETE FROM carritos WHERE id_carrito = :id_carrito";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_carrito' => $id_carrito]);
    }

    /**
     * Obtiene el número total de ítems distintos en el carrito.
     */
    public function obtenerConteoItems($id_usuario) {
        $id_carrito = $this->obtenerOCrearCarrito($id_usuario);
        $sql = "SELECT SUM(cantidad) as total_items FROM detalle_carrito WHERE id_carrito = :id_carrito";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_carrito' => $id_carrito]);
        $row = $stmt->fetch();
        return $row && $row['total_items'] ? (int)$row['total_items'] : 0;
    }
}
