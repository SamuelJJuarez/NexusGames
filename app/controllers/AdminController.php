<?php
/**
 * Controlador de Administración - AdminController
 */

class AdminController {

    public function __construct() {
        // Protección de Seguridad: Solo administradores autenticados
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true || $_SESSION['rol'] !== 'Administrador') {
            $_SESSION['alerta_error'] = "Acceso restringido. Se requiere perfil Administrador.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    /**
     * Dashboard general: KPIs principales y alertas de inventario.
     */
    public function dashboard() {
        $productoModel = new Producto();
        $usuarioModel = new Usuario();
        $pedidoModel = new Pedido();

        // KPIs
        $totalProductos = $productoModel->obtenerTotalProductos();
        $totalUsuarios  = $usuarioModel->obtenerTotalUsuarios();
        $totalPedidos   = $pedidoModel->obtenerTotalPedidos();
        $totalIngresos  = $pedidoModel->obtenerIngresosTotales();

        // Alertas de stock crítico (stock <= 5)
        $productosBajoStock = $productoModel->obtenerProductosBajoStock(5);

        $pageTitle = "Panel de Control Administrador - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/dashboard.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    public function productos() {
        $productoModel = new Producto();
        $plataformaModel = new Plataforma();

        // Obtener filtros aplicados
        $filtros = [
            'buscar'     => isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '',
            'plataforma' => isset($_GET['plataforma']) ? intval($_GET['plataforma']) : ''
        ];

        // Paginación
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) {
            $page = 1;
        }
        $limit = 25;
        $offset = ($page - 1) * $limit;

        $totalProductos = $productoModel->contarTodosAdmin($filtros);
        $totalPages = ceil($totalProductos / $limit);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        $productos = $productoModel->obtenerTodosAdmin($filtros, $limit, $offset);
        $plataformas = $plataformaModel->obtenerTodas();

        $pageTitle = "Gestión de Productos - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/productos.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Gestión de Productos: Muestra el formulario para crear un producto.
     */
    public function nuevoProducto() {
        $categoriaModel = new Categoria();
        $plataformaModel = new Plataforma();

        $categorias = $categoriaModel->obtenerTodas();
        $plataformas = $plataformaModel->obtenerTodas();

        $pageTitle = "Nuevo Producto - Nexus Gaming";
        $accion = "nuevo";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/producto_form.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Gestión de Productos: Procesa la creación de un nuevo producto (POST).
     */
    public function crearProducto() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = floatval($_POST['precio']);
        $stock = intval($_POST['stock']);
        $id_categoria = intval($_POST['id_categoria']);
        $id_plataforma = intval($_POST['id_plataforma']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        $imagen_url = isset($_POST['imagen_url']) ? trim($_POST['imagen_url']) : '';

        // Validaciones en Backend
        if (empty($nombre) || empty($descripcion) || $id_categoria <= 0 || $id_plataforma <= 0 || empty($imagen_url)) {
            $_SESSION['alerta_error'] = "Por favor, complete todos los campos obligatorios.";
            header('Location: ' . BASE_URL . '/admin/productos/nuevo');
            exit;
        }

        if ($precio <= 0) {
            $_SESSION['alerta_error'] = "El precio debe ser superior a $0.00.";
            header('Location: ' . BASE_URL . '/admin/productos/nuevo');
            exit;
        }

        if ($stock < 0) {
            $_SESSION['alerta_error'] = "El stock no puede ser un número negativo.";
            header('Location: ' . BASE_URL . '/admin/productos/nuevo');
            exit;
        }

        $productoModel = new Producto();
        $data = [
            'nombre'        => $nombre,
            'descripcion'   => $descripcion,
            'precio'        => $precio,
            'stock'         => $stock,
            'id_categoria'  => $id_categoria,
            'id_plataforma' => $id_plataforma,
            'activo'        => $activo
        ];

        $id_producto = $productoModel->guardar($data);

        if ($id_producto) {
            // Guardar la imagen principal desde URL
            if (!empty($imagen_url)) {
                $productoModel->guardarImagenPrincipal($id_producto, $imagen_url);
            }
            $_SESSION['alerta_exito'] = "Producto creado de manera exitosa.";
        } else {
            $_SESSION['alerta_error'] = "Error al intentar crear el producto.";
        }

        header('Location: ' . BASE_URL . '/admin/productos');
        exit;
    }

    /**
     * Gestión de Productos: Muestra el formulario para editar un producto.
     */
    public function editarProducto($id) {
        $id = intval($id);
        $productoModel = new Producto();
        $categoriaModel = new Categoria();
        $plataformaModel = new Plataforma();

        $producto = $productoModel->obtenerPorId($id);
        
        if (!$producto) {
            $_SESSION['alerta_error'] = "El producto solicitado no existe.";
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        $categorias = $categoriaModel->obtenerTodas();
        $plataformas = $plataformaModel->obtenerTodas();

        // Parámetros de paginación y búsqueda previos para regresar en el mismo estado
        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        $prevPlataforma = isset($_GET['plataforma']) ? intval($_GET['plataforma']) : '';

        $pageTitle = "Editar Producto - " . htmlspecialchars($producto['nombre']);
        $accion = "editar";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/producto_form.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Gestión de Productos: Procesa la edición del producto (POST).
     */
    public function actualizarProducto($id) {
        $id = intval($id);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        // Parámetros previos de paginación y búsqueda para redirección
        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        $prevPlataforma = isset($_GET['plataforma']) ? intval($_GET['plataforma']) : '';

        $redirectUrl = BASE_URL . '/admin/productos?page=' . $prevPage;
        if (!empty($prevBuscar)) {
            $redirectUrl .= '&buscar=' . urlencode($prevBuscar);
        }
        if (!empty($prevPlataforma)) {
            $redirectUrl .= '&plataforma=' . $prevPlataforma;
        }

        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = floatval($_POST['precio']);
        $stock = intval($_POST['stock']);
        $id_categoria = intval($_POST['id_categoria']);
        $id_plataforma = intval($_POST['id_plataforma']);
        $activo = isset($_POST['activo']) ? 1 : 0;
        $imagen_url = isset($_POST['imagen_url']) ? trim($_POST['imagen_url']) : '';

        // Validaciones
        if (empty($nombre) || empty($descripcion) || $id_categoria <= 0 || $id_plataforma <= 0 || empty($imagen_url)) {
            $_SESSION['alerta_error'] = "Por favor, complete todos los campos obligatorios.";
            header('Location: ' . BASE_URL . '/admin/productos/editar/' . $id . '?page=' . $prevPage . '&buscar=' . urlencode($prevBuscar) . '&plataforma=' . $prevPlataforma);
            exit;
        }

        if ($precio <= 0) {
            $_SESSION['alerta_error'] = "El precio debe ser superior a $0.00.";
            header('Location: ' . BASE_URL . '/admin/productos/editar/' . $id . '?page=' . $prevPage . '&buscar=' . urlencode($prevBuscar) . '&plataforma=' . $prevPlataforma);
            exit;
        }

        if ($stock < 0) {
            $_SESSION['alerta_error'] = "El stock no puede ser un número negativo.";
            header('Location: ' . BASE_URL . '/admin/productos/editar/' . $id . '?page=' . $prevPage . '&buscar=' . urlencode($prevBuscar) . '&plataforma=' . $prevPlataforma);
            exit;
        }

        $productoModel = new Producto();
        $data = [
            'nombre'        => $nombre,
            'descripcion'   => $descripcion,
            'precio'        => $precio,
            'stock'         => $stock,
            'id_categoria'  => $id_categoria,
            'id_plataforma' => $id_plataforma,
            'activo'        => $activo
        ];

        $res = $productoModel->actualizar($id, $data);

        if ($res) {
            // Guardar la imagen principal desde URL
            if (!empty($imagen_url)) {
                $productoModel->guardarImagenPrincipal($id, $imagen_url);
            }
            $_SESSION['alerta_exito'] = "Producto actualizado correctamente.";
        } else {
            $_SESSION['alerta_error'] = "No se pudieron guardar las modificaciones.";
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * Gestión de Productos: Desactiva un producto (borrado lógico por seguridad).
     */
    public function eliminarProducto($id) {
        $id = intval($id);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/admin/productos');
            exit;
        }

        // Parámetros previos de paginación y búsqueda
        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        $prevPlataforma = isset($_GET['plataforma']) ? intval($_GET['plataforma']) : '';
        
        $redirectUrl = BASE_URL . '/admin/productos?page=' . $prevPage;
        if (!empty($prevBuscar)) {
            $redirectUrl .= '&buscar=' . urlencode($prevBuscar);
        }
        if (!empty($prevPlataforma)) {
            $redirectUrl .= '&plataforma=' . $prevPlataforma;
        }

        $productoModel = new Producto();
        $res = $productoModel->desactivar($id);

        if ($res) {
            $_SESSION['alerta_exito'] = "El producto ha sido desactivado en catálogo.";
        } else {
            $_SESSION['alerta_error'] = "No se pudo desactivar el producto.";
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * Gestión de Usuarios: Muestra lista de todos los usuarios registrados.
     */
    public function usuarios() {
        $usuarioModel = new Usuario();

        // Obtener filtros
        $buscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) {
            $page = 1;
        }
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $filtros = ['buscar' => $buscar];

        $totalUsuarios = $usuarioModel->contarTodosAdmin($filtros);
        $totalPages = ceil($totalUsuarios / $limit);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        if ($page > $totalPages) {
            $page = $totalPages;
            $offset = ($page - 1) * $limit;
        }

        $usuarios = $usuarioModel->obtenerTodosAdmin($filtros, $limit, $offset);

        $pageTitle = "Gestión de Usuarios - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/usuarios.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Gestión de Usuarios: Activa/Desactiva cuenta (POST).
     */
    public function toggleUsuario($id) {
        $id = intval($id);
        
        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';

        $redirectUrl = BASE_URL . '/admin/usuarios?page=' . $prevPage;
        if (!empty($prevBuscar)) {
            $redirectUrl .= '&buscar=' . urlencode($prevBuscar);
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Prevenir que el propio administrador se desactive a sí mismo
        if ($id === $_SESSION['id_usuario']) {
            $_SESSION['alerta_error'] = "No puedes desactivar tu propia cuenta.";
            header('Location: ' . $redirectUrl);
            exit;
        }

        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->obtenerPorId($id);

        if ($usuario) {
            $nuevoEstado = $usuario['activo'] ? 0 : 1;
            $usuarioModel->actualizarEstado($id, $nuevoEstado);
            $_SESSION['alerta_exito'] = "Estado de usuario modificado correctamente.";
        } else {
            $_SESSION['alerta_error'] = "El usuario no existe.";
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * Gestión de Usuarios: Cambia el rol de un usuario (POST).
     */
    public function cambiarRol($id) {
        $id = intval($id);

        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';

        $redirectUrl = BASE_URL . '/admin/usuarios?page=' . $prevPage;
        if (!empty($prevBuscar)) {
            $redirectUrl .= '&buscar=' . urlencode($prevBuscar);
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $redirectUrl);
            exit;
        }

        // Prevenir que el propio administrador se cambie de rol a sí mismo
        if ($id === $_SESSION['id_usuario']) {
            $_SESSION['alerta_error'] = "No puedes rebajar tu propio perfil administrativo.";
            header('Location: ' . $redirectUrl);
            exit;
        }

        $id_rol = isset($_POST['id_rol']) ? intval($_POST['id_rol']) : 0;

        if ($id_rol === 1 || $id_rol === 2) {
            $usuarioModel = new Usuario();
            $usuarioModel->actualizarRol($id, $id_rol);
            $_SESSION['alerta_exito'] = "Rol del usuario modificado con éxito.";
        } else {
            $_SESSION['alerta_error'] = "Rol especificado no válido.";
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * Gestión de Pedidos: Muestra lista de todos los pedidos históricos.
     */
    public function pedidos() {
        $pedidoModel = new Pedido();
        
        $estado = isset($_GET['estado']) ? sanitizeInput($_GET['estado']) : '';
        $buscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        if ($page < 1) {
            $page = 1;
        }
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $filtros = [
            'estado' => $estado,
            'buscar' => $buscar
        ];

        $totalPedidos = $pedidoModel->contarTodosAdminPaginado($filtros);
        $totalPages = ceil($totalPedidos / $limit);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        if ($page > $totalPages) {
            $page = $totalPages;
            $offset = ($page - 1) * $limit;
        }

        $pedidos = $pedidoModel->obtenerTodosAdminPaginado($filtros, $limit, $offset);

        $pageTitle = "Gestión de Pedidos - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/pedidos.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Gestión de Pedidos: Muestra el detalle de compra para administración.
     */
    public function pedidoDetalle($id) {
        $id_pedido = intval($id);
        $pedidoModel = new Pedido();
        $detallePedidoModel = new DetallePedido();

        $pedido = $pedidoModel->obtenerPorId($id_pedido);

        if (!$pedido) {
            $_SESSION['alerta_error'] = "El pedido no existe.";
            header('Location: ' . BASE_URL . '/admin/pedidos');
            exit;
        }

        $articulos = $detallePedidoModel->obtenerPorPedido($id_pedido);

        // Parámetros previos para regresar en el mismo estado
        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        $prevEstado = isset($_GET['estado']) ? sanitizeInput($_GET['estado']) : '';

        $pageTitle = "Gestión del Pedido #" . $pedido['id_pedido'] . " - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/admin_sidebar.php';
        require_once ROOT_DIR . '/app/views/admin/pedido_detalle.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Gestión de Pedidos: Cambia el estado de un pedido en curso (POST).
     */
    public function cambiarEstadoPedido($id) {
        $id_pedido = intval($id);

        $prevPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $prevBuscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
        $prevEstado = isset($_GET['estado']) ? sanitizeInput($_GET['estado']) : '';

        $redirectUrl = BASE_URL . '/admin/pedidos/detalle/' . $id_pedido . '?page=' . $prevPage;
        if (!empty($prevBuscar)) {
            $redirectUrl .= '&buscar=' . urlencode($prevBuscar);
        }
        if (!empty($prevEstado)) {
            $redirectUrl .= '&estado=' . urlencode($prevEstado);
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $redirectUrl);
            exit;
        }

        $nuevoEstado = isset($_POST['estado']) ? sanitizeInput($_POST['estado']) : '';

        $pedidoModel = new Pedido();
        $res = $pedidoModel->actualizarEstado($id_pedido, $nuevoEstado);

        if ($res) {
            $_SESSION['alerta_exito'] = "El estado del pedido #" . $id_pedido . " cambió a " . $nuevoEstado . ".";
        } else {
            $_SESSION['alerta_error'] = "No se pudo actualizar el estado del pedido.";
        }

        header('Location: ' . $redirectUrl);
        exit;
    }

    /**
     * Helper privado para subir y guardar imágenes físicas de productos en el servidor.
     */
    private function subirImagenProducto($id_producto, $fileInfo, $principal = false) {
        // Asegurar que la carpeta exista
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        $fileName = $fileInfo['name'];
        $fileSize = $fileInfo['size'];
        $fileTmp  = $fileInfo['tmp_name'];
        
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];

        // Validaciones
        if (!in_array($ext, $extensionesPermitidas)) {
            $_SESSION['alerta_error'] = "Formato de imagen no permitido. Use JPG, PNG o WEBP.";
            return false;
        }

        if ($fileSize > MAX_UPLOAD_SIZE) {
            $_SESSION['alerta_error'] = "La imagen excede el límite de 2MB.";
            return false;
        }

        // Generar un nombre único de archivo para prevenir colisiones
        $nuevoNombre = "prod_" . $id_producto . "_" . time() . "_" . uniqid() . "." . $ext;
        $destino = UPLOAD_DIR . $nuevoNombre;

        if (move_uploaded_file($fileTmp, $destino)) {
            $productoModel = new Producto();
            return $productoModel->registrarImagen($id_producto, $nuevoNombre, $principal);
        }

        return false;
    }
}
