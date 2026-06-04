<?php
/**
 * Modelo Pedido - Acceso a Datos (DAO)
 */

class Pedido {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Consolida una compra creando el Pedido, Detalles del Pedido, descontando stock y vaciando el carrito en una transacción.
     * 
     * @param int $id_usuario
     * @param int $id_metodo_pago
     * @param array $items Detalle del carrito de compras
     * @return int|false Retorna el ID del pedido generado o false si falló.
     */
    public function crearPedido($id_usuario, $id_metodo_pago, $items) {
        if (empty($items)) {
            return false;
        }

        // Iniciar transacción de base de datos
        $this->db->beginTransaction();

        try {
            $total = 0.00;

            // 1. Validar existencias en stock de cada producto y calcular el total real
            foreach ($items as $item) {
                $id_prod = $item['id_producto'];
                $cant = intval($item['cantidad']);

                // Consultar stock actual
                $sqlCheck = "SELECT precio, stock, nombre, activo FROM productos WHERE id_producto = :id LIMIT 1 FOR UPDATE";
                $stmtCheck = $this->db->prepare($sqlCheck);
                $stmtCheck->execute(['id' => $id_prod]);
                $prod = $stmtCheck->fetch();

                if (!$prod || !$prod['activo'] || intval($prod['stock']) < $cant) {
                    throw new Exception("Stock insuficiente o producto inactivo para: " . ($prod ? $prod['nombre'] : "ID #$id_prod"));
                }

                $sub = floatval($prod['precio']) * $cant;
                $total += $sub;
            }

            // 2. Insertar cabecera del Pedido
            $sqlPed = "INSERT INTO pedidos (id_usuario, id_metodo_pago, total, estado) 
                       VALUES (:id_usuario, :id_metodo_pago, :total, 'Pendiente')";
            $stmtPed = $this->db->prepare($sqlPed);
            $stmtPed->execute([
                'id_usuario'     => $id_usuario,
                'id_metodo_pago' => $id_metodo_pago,
                'total'          => $total
            ]);
            $id_pedido = (int)$this->db->lastInsertId();

            // 3. Procesar las líneas de detalle y descontar stock
            $sqlLine = "INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, subtotal) 
                        VALUES (:id_pedido, :id_producto, :cantidad, :precio_unitario, :subtotal)";
            $stmtLine = $this->db->prepare($sqlLine);

            $sqlStock = "UPDATE productos SET stock = stock - :cantidad WHERE id_producto = :id";
            $stmtStock = $this->db->prepare($sqlStock);

            foreach ($items as $item) {
                $id_prod = $item['id_producto'];
                $cant = intval($item['cantidad']);
                $precio_unit = floatval($item['precio']);
                $sub = $precio_unit * $cant;

                // Insertar detalle de pedido
                $stmtLine->execute([
                    'id_pedido'       => $id_pedido,
                    'id_producto'     => $id_prod,
                    'cantidad'        => $cant,
                    'precio_unitario' => $precio_unit,
                    'subtotal'        => $sub
                ]);

                // Reducir stock del producto
                $stmtStock->execute([
                    'cantidad' => $cant,
                    'id'       => $id_prod
                ]);
            }

            // 4. Vaciar el carrito del usuario
            // Al eliminar el carrito cabecera, la base de datos con ON DELETE CASCADE limpia los detalles del carrito.
            $sqlClear = "DELETE FROM carritos WHERE id_usuario = :id_usuario";
            $stmtClear = $this->db->prepare($sqlClear);
            $stmtClear->execute(['id_usuario' => $id_usuario]);

            // Confirmar transacción
            $this->db->commit();
            return $id_pedido;

        } catch (Exception $e) {
            // Revertir cualquier cambio en caso de error
            $this->db->rollBack();
            error_log("Error al crear pedido transaccional: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene el historial de pedidos de un cliente.
     */
    public function obtenerTodosPorUsuario($id_usuario) {
        $sql = "SELECT p.*, mp.nombre as metodo_pago_nombre 
                FROM pedidos p
                JOIN metodos_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                WHERE p.id_usuario = :id_usuario
                ORDER BY p.fecha_pedido DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_usuario' => $id_usuario]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene los datos detallados de un pedido por su ID.
     */
    public function obtenerPorId($id_pedido) {
        $sql = "SELECT p.*, mp.nombre as metodo_pago_nombre, 
                       u.nombre as usuario_nombre, u.apellido as usuario_apellido, u.correo as usuario_correo, u.telefono as usuario_telefono
                FROM pedidos p
                JOIN metodos_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                JOIN usuarios u ON p.id_usuario = u.id_usuario
                WHERE p.id_pedido = :id_pedido LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_pedido' => $id_pedido]);
        return $stmt->fetch();
    }

    /**
     * Obtiene los detalles de un pedido para administración (con filtros).
     */
    public function obtenerTodosAdmin($estado = null) {
        $sql = "SELECT p.*, mp.nombre as metodo_pago_nombre, u.nombre as usuario_nombre, u.apellido as usuario_apellido
                FROM pedidos p
                JOIN metodos_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                JOIN usuarios u ON p.id_usuario = u.id_usuario";
        
        $params = [];
        if ($estado) {
            $sql .= " WHERE p.estado = :estado";
            $params['estado'] = $estado;
        }
        
        $sql .= " ORDER BY p.fecha_pedido DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Actualiza el estado de un pedido (Administración).
     */
    public function actualizarEstado($id_pedido, $nuevo_estado) {
        // Validar que el estado sea permitido
        $estadosPermitidos = ['Pendiente', 'Pagado', 'Enviado', 'Entregado', 'Cancelado'];
        if (!in_array($nuevo_estado, $estadosPermitidos)) {
            return false;
        }

        // Si se cancela el pedido, restablecer el stock de los productos.
        if ($nuevo_estado === 'Cancelado') {
            // Obtener el estado actual para no restaurar stock dos veces
            $sqlCur = "SELECT estado FROM pedidos WHERE id_pedido = :id LIMIT 1";
            $stmtCur = $this->db->prepare($sqlCur);
            $stmtCur->execute(['id' => $id_pedido]);
            $cur = $stmtCur->fetch();

            if ($cur && $cur['estado'] !== 'Cancelado') {
                $this->db->beginTransaction();
                try {
                    // Obtener detalles del pedido
                    $sqlLines = "SELECT id_producto, cantidad FROM detalle_pedido WHERE id_pedido = :id_pedido";
                    $stmtLines = $this->db->prepare($sqlLines);
                    $stmtLines->execute(['id_pedido' => $id_pedido]);
                    $items = $stmtLines->fetchAll();

                    $sqlRestore = "UPDATE productos SET stock = stock + :cantidad WHERE id_producto = :id";
                    $stmtRestore = $this->db->prepare($sqlRestore);

                    foreach ($items as $item) {
                        $stmtRestore->execute([
                            'cantidad' => intval($item['cantidad']),
                            'id'       => $item['id_producto']
                        ]);
                    }

                    $sqlUpdate = "UPDATE pedidos SET estado = 'Cancelado' WHERE id_pedido = :id";
                    $stmtUpdate = $this->db->prepare($sqlUpdate);
                    $stmtUpdate->execute(['id' => $id_pedido]);

                    $this->db->commit();
                    return true;
                } catch (Exception $e) {
                    $this->db->rollBack();
                    error_log("Error al cancelar pedido y restaurar stock: " . $e->getMessage());
                    return false;
                }
            }
        }

        $sql = "UPDATE pedidos SET estado = :estado WHERE id_pedido = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'estado' => $nuevo_estado,
            'id'     => $id_pedido
        ]);
    }

    /**
     * Cuenta el total de pedidos registrados.
     */
    public function obtenerTotalPedidos() {
        $sql = "SELECT COUNT(*) as total FROM pedidos";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }

    /**
     * Obtiene KPIs financieros de ventas para el dashboard.
     */
    public function obtenerIngresosTotales() {
        $sql = "SELECT SUM(total) as ingresos FROM pedidos WHERE estado != 'Cancelado'";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result && $result['ingresos'] ? (float)$result['ingresos'] : 0.0;
    }

    /**
     * Obtiene los pedidos históricos aplicando filtros (estado, buscar por cliente), limit y offset.
     */
    public function obtenerTodosAdminPaginado($filtros = [], $limit = 20, $offset = 0) {
        $sql = "SELECT p.*, mp.nombre as metodo_pago_nombre, u.nombre as usuario_nombre, u.apellido as usuario_apellido
                FROM pedidos p
                JOIN metodos_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                JOIN usuarios u ON p.id_usuario = u.id_usuario
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['estado'])) {
            $sql .= " AND p.estado = :estado";
            $params['estado'] = $filtros['estado'];
        }
        
        if (!empty($filtros['buscar'])) {
            $sql .= " AND (u.nombre LIKE :buscar1 OR u.apellido LIKE :buscar2 OR CONCAT(u.nombre, ' ', u.apellido) LIKE :buscar3)";
            $params['buscar1'] = '%' . $filtros['buscar'] . '%';
            $params['buscar2'] = '%' . $filtros['buscar'] . '%';
            $params['buscar3'] = '%' . $filtros['buscar'] . '%';
        }
        
        $sql .= " ORDER BY p.fecha_pedido DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de pedidos aplicando filtros (estado, buscar por cliente).
     */
    public function contarTodosAdminPaginado($filtros = []) {
        $sql = "SELECT COUNT(*) as total
                FROM pedidos p
                JOIN usuarios u ON p.id_usuario = u.id_usuario
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['estado'])) {
            $sql .= " AND p.estado = :estado";
            $params['estado'] = $filtros['estado'];
        }
        
        if (!empty($filtros['buscar'])) {
            $sql .= " AND (u.nombre LIKE :buscar1 OR u.apellido LIKE :buscar2 OR CONCAT(u.nombre, ' ', u.apellido) LIKE :buscar3)";
            $params['buscar1'] = '%' . $filtros['buscar'] . '%';
            $params['buscar2'] = '%' . $filtros['buscar'] . '%';
            $params['buscar3'] = '%' . $filtros['buscar'] . '%';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
}
