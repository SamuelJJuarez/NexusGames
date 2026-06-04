<?php
/**
 * Controlador de API - Expone endpoints REST en formato JSON
 */

class ApiController {
    
    /**
     * Envía una respuesta JSON con código de estado HTTP.
     */
    private function responderJson($datos, $status = 200) {
        header("Content-Type: application/json; charset=utf-8");
        http_response_code($status);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    /**
     * GET /api/productos
     * Retorna el catálogo con filtros opcionales de búsqueda, categoría, plataforma y orden.
     */
    public function productos() {
        try {
            $productoModel = new Producto();
            
            // Recoger filtros del query string
            $filtros = [
                'buscar'     => isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '',
                'categoria'  => isset($_GET['categoria']) ? intval($_GET['categoria']) : '',
                'plataforma' => isset($_GET['plataforma']) ? intval($_GET['plataforma']) : '',
                'orden'      => isset($_GET['orden']) ? trim(strip_tags($_GET['orden'])) : ''
            ];

            // Paginación
            $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
            if ($page < 1) {
                $page = 1;
            }
            $limit = 20;
            $offset = ($page - 1) * $limit;

            $totalProductos = $productoModel->contarTodosActivos($filtros);
            $totalPages = ceil($totalProductos / $limit);
            if ($totalPages < 1) {
                $totalPages = 1;
            }

            $productos = $productoModel->obtenerTodosActivos($filtros, $limit, $offset);
            
            // Formatear precios y agregar URL absoluta de la imagen principal
            foreach ($productos as &$prod) {
                $prod['precio'] = floatval($prod['precio']);
                $prod['stock'] = intval($prod['stock']);
                $prod['imagen_principal_url'] = obtenerUrlImagen($prod['imagen_principal']);
            }

            $this->responderJson([
                'success' => true,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalItems' => $totalProductos,
                'limit' => $limit,
                'count' => count($productos),
                'data' => $productos
            ]);
        } catch (Exception $e) {
            $this->responderJson([
                'success' => false,
                'error' => 'Error al obtener productos'
            ], 500);
        }
    }

    /**
     * GET /api/producto/{id}
     * Retorna los detalles técnicos de un producto.
     */
    public function productoDetalle($id) {
        try {
            $productoModel = new Producto();
            $producto = $productoModel->obtenerPorId($id);

            if (!$producto || !$producto['activo']) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Producto no encontrado'
                ], 404);
            }

            $producto['precio'] = floatval($producto['precio']);
            $producto['stock'] = intval($producto['stock']);
            
            // Obtener galería de imágenes
            $imagenes = $productoModel->obtenerImagenes($id);
            $galeria = [];
            foreach ($imagenes as $img) {
                $galeria[] = [
                    'id_imagen' => $img['id_imagen'],
                    'nombre_archivo' => $img['nombre_archivo'],
                    'url' => obtenerUrlImagen($img['nombre_archivo']),
                    'principal' => (bool)$img['principal']
                ];
            }
            $producto['galeria'] = $galeria;

            $this->responderJson([
                'success' => true,
                'data' => $producto
            ]);
        } catch (Exception $e) {
            $this->responderJson([
                'success' => false,
                'error' => 'Error al obtener detalles del producto'
            ], 500);
        }
    }

    /**
     * POST /api/carrito/agregar
     * Agrega un producto al carrito actual vía JSON o POST standard.
     */
    public function carritoAgregar() {
        // Verificar autenticación
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            $this->responderJson([
                'success' => false,
                'error' => 'Debe iniciar sesión para agregar productos al carrito.'
            ], 401);
        }

        try {
            // Leer datos del cuerpo de la petición (JSON o POST)
            $input = json_decode(file_get_contents('php://input'), true);
            $id_producto = isset($input['id_producto']) ? intval($input['id_producto']) : (isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0);
            $cantidad = isset($input['cantidad']) ? intval($input['cantidad']) : (isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1);

            if ($id_producto <= 0 || $cantidad <= 0) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Parámetros inválidos'
                ], 400);
            }

            // Validar stock del producto
            $productoModel = new Producto();
            $producto = $productoModel->obtenerPorId($id_producto);

            if (!$producto || !$producto['activo']) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'El producto no existe o está inactivo.'
                ], 404);
            }

            if ($producto['stock'] <= 0) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Producto agotado / sin stock'
                ], 400);
            }

            // Agregar al carrito utilizando el DAO Carrito
            $carritoModel = new Carrito();
            $res = $carritoModel->agregarProducto($_SESSION['id_usuario'], $id_producto, $cantidad);

            if ($res) {
                // Obtener conteo de ítems actualizado para la insignia del navbar
                $conteo = $carritoModel->obtenerConteoItems($_SESSION['id_usuario']);

                $this->responderJson([
                    'success' => true,
                    'message' => 'Producto agregado al carrito exitosamente.',
                    'items_count' => $conteo
                ]);
            } else {
                $this->responderJson([
                    'success' => false,
                    'error' => 'No se pudo agregar al carrito. Verifique existencias.'
                ], 500);
            }
        } catch (Exception $e) {
            $this->responderJson([
                'success' => false,
                'error' => 'Error del servidor al agregar al carrito'
            ], 500);
        }
    }

    /**
     * GET /api/pedidos/usuario
     * Retorna el historial de compras del cliente autenticado.
     */
    public function pedidosUsuario() {
        // Verificar autenticación
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            $this->responderJson([
                'success' => false,
                'error' => 'Usuario no autenticado'
            ], 401);
        }

        try {
            $pedidoModel = new Pedido();
            $pedidos = $pedidoModel->obtenerTodosPorUsuario($_SESSION['id_usuario']);

            // Para cada pedido, incluir el detalle de líneas compradas
            $detallePedidoModel = new DetallePedido();
            foreach ($pedidos as &$ped) {
                $ped['id_pedido'] = (int)$ped['id_pedido'];
                $ped['total'] = floatval($ped['total']);
                $ped['articulos'] = $detallePedidoModel->obtenerPorPedido($ped['id_pedido']);
                
                foreach ($ped['articulos'] as &$art) {
                    $art['cantidad'] = (int)$art['cantidad'];
                    $art['precio_unitario'] = floatval($art['precio_unitario']);
                    $art['subtotal'] = floatval($art['subtotal']);
                    $art['imagen_url'] = obtenerUrlImagen($art['imagen_principal']);
                }
            }

            $this->responderJson([
                'success' => true,
                'count' => count($pedidos),
                'data' => $pedidos
            ]);
        } catch (Exception $e) {
            $this->responderJson([
                'success' => false,
                'error' => 'Error al recuperar historial de pedidos'
            ], 500);
        }
    }
}

/**
 * Función helper de sanitización básica de entradas de texto.
 */
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
}
