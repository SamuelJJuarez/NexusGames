<?php
/**
 * Modelo Producto - Acceso a Datos (DAO)
 */

class Producto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Obtiene los productos activos aplicando filtros de búsqueda, categoría, plataforma y orden.
     */
    public function obtenerTodosActivos($filtros = [], $limit = null, $offset = null) {
        $sql = "SELECT p.*, c.nombre as categoria_nombre, plat.nombre as plataforma_nombre, 
                       (SELECT nombre_archivo FROM imagenes_producto WHERE id_producto = p.id_producto AND principal = 1 LIMIT 1) as imagen_principal
                FROM productos p
                JOIN categorias c ON p.id_categoria = c.id_categoria
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE p.activo = 1";
        
        $params = [];

        // Filtro por búsqueda de texto (solo por nombre)
        if (!empty($filtros['buscar'])) {
            $sql .= " AND p.nombre LIKE :buscar";
            $params['buscar'] = '%' . $filtros['buscar'] . '%';
        }

        // Filtro por categoría
        if (!empty($filtros['categoria'])) {
            $sql .= " AND p.id_categoria = :categoria";
            $params['categoria'] = $filtros['categoria'];
        }

        // Filtro por plataforma
        if (!empty($filtros['plataforma'])) {
            $sql .= " AND p.id_plataforma = :plataforma";
            $params['plataforma'] = $filtros['plataforma'];
        }

        // Ordenamiento
        $order = " ORDER BY p.fecha_alta DESC";
        if (!empty($filtros['orden'])) {
            switch ($filtros['orden']) {
                case 'precio_asc':
                    $order = " ORDER BY p.precio ASC";
                    break;
                case 'precio_desc':
                    $order = " ORDER BY p.precio DESC";
                    break;
                case 'nombre_asc':
                    $order = " ORDER BY p.nombre ASC";
                    break;
                case 'nombre_desc':
                    $order = " ORDER BY p.nombre DESC";
                    break;
            }
        }
        
        $sql .= $order;

        // Paginación
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        } elseif ($limit !== null) {
            $sql .= " LIMIT " . intval($limit);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de productos activos aplicando filtros de búsqueda, categoría y plataforma (para paginación).
     */
    public function contarTodosActivos($filtros = []) {
        $sql = "SELECT COUNT(*) as total
                FROM productos p
                JOIN categorias c ON p.id_categoria = c.id_categoria
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE p.activo = 1";
        
        $params = [];

        // Filtro por búsqueda de texto
        if (!empty($filtros['buscar'])) {
            $sql .= " AND p.nombre LIKE :buscar";
            $params['buscar'] = '%' . $filtros['buscar'] . '%';
        }

        // Filtro por categoría
        if (!empty($filtros['categoria'])) {
            $sql .= " AND p.id_categoria = :categoria";
            $params['categoria'] = $filtros['categoria'];
        }

        // Filtro por plataforma
        if (!empty($filtros['plataforma'])) {
            $sql .= " AND p.id_plataforma = :plataforma";
            $params['plataforma'] = $filtros['plataforma'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return intval($row['total']);
    }

    /**
     * Obtiene todos los productos del inventario sin importar su estado de actividad (para administración).
     */
    public function obtenerTodosAdmin($filtros = [], $limit = null, $offset = null) {
        $sql = "SELECT p.*, c.nombre as categoria_nombre, plat.nombre as plataforma_nombre, 
                       (SELECT nombre_archivo FROM imagenes_producto WHERE id_producto = p.id_producto AND principal = 1 LIMIT 1) as imagen_principal
                FROM productos p
                JOIN categorias c ON p.id_categoria = c.id_categoria
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE 1=1";
        
        $params = [];

        // Filtro por búsqueda de texto
        if (!empty($filtros['buscar'])) {
            $sql .= " AND p.nombre LIKE :buscar";
            $params['buscar'] = '%' . $filtros['buscar'] . '%';
        }

        // Filtro por plataforma
        if (!empty($filtros['plataforma'])) {
            $sql .= " AND p.id_plataforma = :plataforma";
            $params['plataforma'] = $filtros['plataforma'];
        }

        $sql .= " ORDER BY p.id_producto DESC";
        
        if ($limit !== null && $offset !== null) {
            $sql .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        } elseif ($limit !== null) {
            $sql .= " LIMIT " . intval($limit);
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de productos en la base de datos aplicando filtros de búsqueda y plataforma (para administración).
     */
    public function contarTodosAdmin($filtros = []) {
        $sql = "SELECT COUNT(*) as total
                FROM productos p
                JOIN categorias c ON p.id_categoria = c.id_categoria
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE 1=1";
        
        $params = [];

        // Filtro por búsqueda de texto
        if (!empty($filtros['buscar'])) {
            $sql .= " AND p.nombre LIKE :buscar";
            $params['buscar'] = '%' . $filtros['buscar'] . '%';
        }

        // Filtro por plataforma
        if (!empty($filtros['plataforma'])) {
            $sql .= " AND p.id_plataforma = :plataforma";
            $params['plataforma'] = $filtros['plataforma'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return intval($row['total']);
    }

    /**
     * Obtiene un producto individual por su ID.
     */
    public function obtenerPorId($id) {
        $sql = "SELECT p.*, c.nombre as categoria_nombre, plat.nombre as plataforma_nombre,
                       (SELECT nombre_archivo FROM imagenes_producto WHERE id_producto = p.id_producto AND principal = 1 LIMIT 1) as imagen_principal
                FROM productos p
                JOIN categorias c ON p.id_categoria = c.id_categoria
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE p.id_producto = :id LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Registra un nuevo producto en la base de datos.
     */
    public function guardar($data) {
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria, id_plataforma, activo) 
                VALUES (:nombre, :descripcion, :precio, :stock, :id_categoria, :id_plataforma, :activo)";
        
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            'nombre'        => htmlspecialchars(strip_tags($data['nombre'])),
            'descripcion'   => htmlspecialchars(strip_tags($data['descripcion'])),
            'precio'        => floatval($data['precio']),
            'stock'         => intval($data['stock']),
            'id_categoria'  => intval($data['id_categoria']),
            'id_plataforma' => intval($data['id_plataforma']),
            'activo'        => isset($data['activo']) ? intval($data['activo']) : 1
        ]);

        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Actualiza los datos de un producto existente.
     */
    public function actualizar($id, $data) {
        $sql = "UPDATE productos SET 
                    nombre = :nombre, 
                    descripcion = :descripcion, 
                    precio = :precio, 
                    stock = :stock, 
                    id_categoria = :id_categoria, 
                    id_plataforma = :id_plataforma,
                    activo = :activo
                WHERE id_producto = :id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nombre'        => htmlspecialchars(strip_tags($data['nombre'])),
            'descripcion'   => htmlspecialchars(strip_tags($data['descripcion'])),
            'precio'        => floatval($data['precio']),
            'stock'         => intval($data['stock']),
            'id_categoria'  => intval($data['id_categoria']),
            'id_plataforma' => intval($data['id_plataforma']),
            'activo'        => isset($data['activo']) ? intval($data['activo']) : 1,
            'id'            => $id
        ]);
    }

    /**
     * Realiza una desactivación lógica (desactivado) de un producto.
     */
    public function desactivar($id) {
        $sql = "UPDATE productos SET activo = 0 WHERE id_producto = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Descuenta las unidades de stock al consolidar un pedido.
     */
    public function descontarStock($id_producto, $cantidad) {
        $sql = "UPDATE productos SET stock = stock - :cantidad WHERE id_producto = :id AND stock >= :cantidad";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'cantidad' => intval($cantidad),
            'id'       => $id_producto
        ]);
    }

    /**
     * Gestión de imágenes secundarias y principales.
     */
    public function registrarImagen($id_producto, $nombre_archivo, $principal = 0) {
        // Si se va a registrar como principal, primero quitar la bandera principal de otras imágenes del mismo producto
        if ($principal) {
            $sqlReset = "UPDATE imagenes_producto SET principal = 0 WHERE id_producto = :id_producto";
            $stmtReset = $this->db->prepare($sqlReset);
            $stmtReset->execute(['id_producto' => $id_producto]);
        }

        $sql = "INSERT INTO imagenes_producto (id_producto, nombre_archivo, principal) 
                VALUES (:id_producto, :nombre_archivo, :principal)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_producto'    => $id_producto,
            'nombre_archivo' => $nombre_archivo,
            'principal'      => $principal ? 1 : 0
        ]);
    }

    /**
     * Guarda o actualiza la imagen principal de un producto.
     */
    public function guardarImagenPrincipal($id_producto, $nombre_archivo) {
        // Verificar si ya existe una imagen principal
        $sql = "SELECT id_imagen FROM imagenes_producto WHERE id_producto = :id_producto AND principal = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_producto' => $id_producto]);
        $img = $stmt->fetch();

        if ($img) {
            // Actualizar
            $sqlUpd = "UPDATE imagenes_producto SET nombre_archivo = :nombre_archivo WHERE id_imagen = :id_imagen";
            $stmtUpd = $this->db->prepare($sqlUpd);
            return $stmtUpd->execute([
                'nombre_archivo' => $nombre_archivo,
                'id_imagen' => $img['id_imagen']
            ]);
        } else {
            // Si no hay principal, registrar como principal
            return $this->registrarImagen($id_producto, $nombre_archivo, 1);
        }
    }

    /**
     * Obtiene todas las imágenes asociadas a un producto.
     */
    public function obtenerImagenes($id_producto) {
        $sql = "SELECT * FROM imagenes_producto WHERE id_producto = :id_producto ORDER BY principal DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_producto' => $id_producto]);
        return $stmt->fetchAll();
    }

    /**
     * Elimina una imagen específica del producto de la BD.
     */
    public function eliminarImagen($id_imagen) {
        $sql = "DELETE FROM imagenes_producto WHERE id_imagen = :id_imagen";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id_imagen' => $id_imagen]);
    }

    /**
     * Obtiene el total de productos.
     */
    public function obtenerTotalProductos() {
        $sql = "SELECT COUNT(*) as total FROM productos WHERE activo = 1";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }

    /**
     * Obtiene productos cuyo stock sea inferior a una cantidad crítica (por defecto 5 unidades).
     */
    public function obtenerProductosBajoStock($limite = 5) {
        $sql = "SELECT p.*, plat.nombre as plataforma_nombre 
                FROM productos p 
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE p.stock <= :limite AND p.activo = 1 
                ORDER BY p.stock ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['limite' => $limite]);
        return $stmt->fetchAll();
    }

    /**
     * Obtiene productos destacados para la página de inicio.
     */
    public function obtenerDestacados($limite = 6) {
        $sql = "SELECT p.*, plat.nombre as plataforma_nombre,
                       (SELECT nombre_archivo FROM imagenes_producto WHERE id_producto = p.id_producto AND principal = 1 LIMIT 1) as imagen_principal
                FROM productos p
                JOIN plataformas plat ON p.id_plataforma = plat.id_plataforma
                WHERE p.activo = 1 AND p.stock > 0
                ORDER BY p.fecha_alta DESC LIMIT :limite";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
