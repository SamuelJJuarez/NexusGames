<?php
/**
 * Controlador de Inicio - HomeController
 */

class HomeController {
    
    /**
     * Carga y muestra la página de inicio.
     */
    public function index() {
        $productoModel = new Producto();
        $categoriaModel = new Categoria();

        // Obtener productos destacados (últimos 6 agregados con stock disponible)
        $productosDestacados = $productoModel->obtenerDestacados(6);
        
        // Obtener todas las categorías para listado
        $categorias = $categoriaModel->obtenerTodas();

        $pageTitle = "Nexus Gaming - Tu Tienda Gamer";
        
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/home/index.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }
}
