<?php
/**
 * Controlador de Pedidos - PedidoController
 */

class PedidoController {

    public function __construct() {
        // Todos los pedidos requieren inicio de sesión
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            $_SESSION['alerta_error'] = "Debe iniciar sesión para realizar pedidos.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    /**
     * Procesa la confirmación de la compra (POST).
     * Consolida el carrito en un pedido real reduciendo stock.
     */
    public function confirmar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        $id_metodo_pago = isset($_POST['id_metodo_pago']) ? intval($_POST['id_metodo_pago']) : 0;

        if ($id_metodo_pago <= 0) {
            $_SESSION['alerta_error'] = "Por favor, seleccione un método de pago válido.";
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }

        // Obtener detalles del carrito
        $carritoModel = new Carrito();
        $items = $carritoModel->obtenerDetalles($_SESSION['id_usuario']);

        if (empty($items)) {
            $_SESSION['alerta_error'] = "Su carrito está vacío. No puede realizar un pedido.";
            header('Location: ' . BASE_URL . '/catalogo');
            exit;
        }

        // Crear el pedido utilizando la transacción encapsulada en el modelo Pedido (DAO)
        $pedidoModel = new Pedido();
        $id_pedido = $pedidoModel->crearPedido($_SESSION['id_usuario'], $id_metodo_pago, $items);

        if ($id_pedido) {
            $_SESSION['alerta_exito'] = "¡Pedido realizado con éxito! Gracias por tu compra.";
            header('Location: ' . BASE_URL . '/pedidos/detalle/' . $id_pedido);
            exit;
        } else {
            $_SESSION['alerta_error'] = "Hubo un problema al procesar su compra. Por favor, verifique el stock de los productos e intente de nuevo.";
            header('Location: ' . BASE_URL . '/carrito');
            exit;
        }
    }

    /**
     * Muestra la lista histórica de pedidos del cliente autenticado.
     */
    public function historial() {
        $pedidoModel = new Pedido();
        $pedidos = $pedidoModel->obtenerTodosPorUsuario($_SESSION['id_usuario']);

        $pageTitle = "Mis Pedidos Gamer - Nexus Gaming";
        
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/pedidos/historial.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Muestra el detalle completo de un pedido específico.
     * Protege que clientes solo puedan ver sus propios pedidos.
     */
    public function detalle($id) {
        $id_pedido = intval($id);
        
        $pedidoModel = new Pedido();
        $pedido = $pedidoModel->obtenerPorId($id_pedido);

        // Seguridad: Verificar que el pedido exista y pertenezca al usuario en sesión
        // (A menos que sea administrador, en cuyo caso sí puede verlo)
        if (!$pedido || ($pedido['id_usuario'] !== $_SESSION['id_usuario'] && $_SESSION['rol'] !== 'Administrador')) {
            $_SESSION['alerta_error'] = "No tiene permisos para ver los detalles de este pedido o este no existe.";
            header('Location: ' . BASE_URL . '/pedidos/historial');
            exit;
        }

        // Obtener artículos del pedido
        $detallePedidoModel = new DetallePedido();
        $articulos = $detallePedidoModel->obtenerPorPedido($id_pedido);

        $pageTitle = "Detalle del Pedido #" . $pedido['id_pedido'] . " - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/pedidos/detalle.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }
}
