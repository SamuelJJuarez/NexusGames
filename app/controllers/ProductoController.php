<?php
/**
 * Controlador de Productos - ProductoController
 */

class ProductoController {

    /**
     * Muestra la vista de catálogo general con soporte de filtros.
     */
    public function index() {
        $productoModel = new Producto();
        $categoriaModel = new Categoria();
        $plataformaModel = new Plataforma();

        // Obtener filtros aplicados desde la petición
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

        // Obtener total de productos que coinciden con los filtros
        $totalProductos = $productoModel->contarTodosActivos($filtros);
        $totalPages = ceil($totalProductos / $limit);
        if ($totalPages < 1) {
            $totalPages = 1;
        }

        // Obtener datos aplicando filtros mediante el DAO con paginación
        $productos = $productoModel->obtenerTodosActivos($filtros, $limit, $offset);
        $categorias = $categoriaModel->obtenerTodas();
        $plataformas = $plataformaModel->obtenerTodas();

        $pageTitle = "Catálogo Gamer - Nexus Gaming";
        
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/catalogo/index.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Muestra el detalle técnico y la galería de un producto específico.
     */
    public function detalle($id) {
        $id = intval($id);
        $productoModel = new Producto();
        
        $producto = $productoModel->obtenerPorId($id);

        if (!$producto || !$producto['activo']) {
            $_SESSION['alerta_error'] = "El producto que intenta consultar no existe.";
            header('Location: ' . BASE_URL . '/catalogo');
            exit;
        }

        // Obtener galería de imágenes del producto
        $imagenes = $productoModel->obtenerImagenes($id);

        $pageTitle = htmlspecialchars($producto['nombre']) . " - Nexus Gaming";
        
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/catalogo/detalle.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }
}
