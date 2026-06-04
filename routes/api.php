<?php
/**
 * Rutas de la API de Interoperabilidad (Retornan JSON)
 */

// Obtener catálogo con filtros de búsqueda, categoría y plataforma
$router->get('api/productos', 'ApiController@productos');

// Obtener detalles de un producto por ID
$router->get('api/producto/:id', 'ApiController@productoDetalle');

// Agregar producto al carrito vía AJAX
$router->post('api/carrito/agregar', 'ApiController@carritoAgregar');

// Obtener historial de pedidos del usuario autenticado
$router->get('api/pedidos/usuario', 'ApiController@pedidosUsuario');
