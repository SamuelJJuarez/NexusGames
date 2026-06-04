<?php
/**
 * Controlador de Carrito de Compras - CarritoController
 */

class CarritoController {

    public function __construct() {
        // Todas las acciones del carrito requieren inicio de sesión
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            $_SESSION['alerta_error'] = "Debe iniciar sesión para acceder al carrito de compras.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    /**
     * Muestra la vista del carrito con los productos agregados.
     */
    public function index() {
        $carritoModel = new Carrito();
        $items = $carritoModel->obtenerDetalles($_SESSION['id_usuario']);

        // Calcular subtotal y total
        $subtotal = 0.00;
        foreach ($items as $item) {
            $subtotal += floatval($item['subtotal']);
        }
        $total = $subtotal; // Si no hay cargos por envío

        $pageTitle = "Mi Carrito Gamer - Nexus Gaming";
        
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/carrito/index.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Agrega un producto al carrito de compras (soporte tradicional POST).
     */
    public function agregar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/catalogo');
            exit;
        }

        $id_producto = isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0;
        $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;

        if ($id_producto <= 0 || $cantidad <= 0) {
            $_SESSION['alerta_error'] = "Parámetros de producto no válidos.";
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        $productoModel = new Producto();
        $producto = $productoModel->obtenerPorId($id_producto);

        if (!$producto || !$producto['activo']) {
            $_SESSION['alerta_error'] = "El producto solicitado no está disponible.";
            header('Location: ' . BASE_URL . '/catalogo');
            exit;
        }

        if ($producto['stock'] < $cantidad) {
            $_SESSION['alerta_error'] = "No hay suficiente stock para la cantidad solicitada.";
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        $carritoModel = new Carrito();
        $res = $carritoModel->agregarProducto($_SESSION['id_usuario'], $id_producto, $cantidad);

        if ($res) {
            $_SESSION['alerta_exito'] = "Producto agregado al carrito de compras.";
        } else {
            $_SESSION['alerta_error'] = "No se pudo agregar el producto.";
        }

        header('Location: ' . BASE_URL . '/carrito');
        exit;
    }

    /**
     * Actualiza la cantidad de un ítem en el carrito desde la vista.
     */
    public function actualizar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        $id_producto = isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0;
        $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;

        if ($id_producto <= 0) {
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        $carritoModel = new Carrito();
        $res = $carritoModel->actualizarCantidad($_SESSION['id_usuario'], $id_producto, $cantidad);

        if ($res) {
            $_SESSION['alerta_exito'] = "Carrito actualizado correctamente.";
        } else {
            $_SESSION['alerta_error'] = "No se pudo actualizar la cantidad en el carrito.";
        }

        header('Location: ' . BASE_URL . '/carrito');
        exit;
    }

    /**
     * Elimina un producto del carrito.
     */
    public function eliminar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        $id_producto = isset($_POST['id_producto']) ? intval($_POST['id_producto']) : 0;

        if ($id_producto <= 0) {
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        $carritoModel = new Carrito();
        $res = $carritoModel->eliminarProducto($_SESSION['id_usuario'], $id_producto);

        if ($res) {
            $_SESSION['alerta_exito'] = "Producto removido del carrito.";
        } else {
            $_SESSION['alerta_error'] = "No se pudo remover el producto.";
        }

        header('Location: ' . BASE_URL . '/carrito');
        exit;
    }
}
