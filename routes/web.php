<?php
/**
 * Rutas de la Aplicación Web (Vistas HTML)
 */

// Rutas Públicas / Inicio
$router->get('', 'HomeController@index');

// Rutas de Autenticación
$router->get('login', 'AuthController@showLogin');
$router->post('login', 'AuthController@login');
$router->get('registro', 'AuthController@showRegistro');
$router->post('registro', 'AuthController@registro');
$router->get('logout', 'AuthController@logout');

// Rutas del Catálogo de Productos
$router->get('catalogo', 'ProductoController@index');
$router->get('producto/:id', 'ProductoController@detalle');

// Rutas del Carrito (Protegidas por lógica en controlador)
$router->get('carrito', 'CarritoController@index');
$router->post('carrito/agregar', 'CarritoController@agregar');
$router->post('carrito/actualizar', 'CarritoController@actualizar');
$router->post('carrito/eliminar', 'CarritoController@eliminar');

// Rutas de Pedidos (Protegidas por lógica en controlador)
$router->get('pedidos/confirmar', 'PedidoController@confirmarForm');
$router->post('pedidos/confirmar', 'PedidoController@confirmar');
$router->get('pedidos/historial', 'PedidoController@historial');
$router->get('pedidos/detalle/:id', 'PedidoController@detalle');

// Panel de Administración (Protegidas por rol en controlador)
$router->get('admin/dashboard', 'AdminController@dashboard');

// Gestión de Productos (Admin)
$router->get('admin/productos', 'AdminController@productos');
$router->get('admin/productos/nuevo', 'AdminController@nuevoProducto');
$router->post('admin/productos/nuevo', 'AdminController@crearProducto');
$router->get('admin/productos/editar/:id', 'AdminController@editarProducto');
$router->post('admin/productos/editar/:id', 'AdminController@actualizarProducto');
$router->post('admin/productos/eliminar/:id', 'AdminController@eliminarProducto');

// Gestión de Usuarios (Admin)
$router->get('admin/usuarios', 'AdminController@usuarios');
$router->post('admin/usuarios/toggle/:id', 'AdminController@toggleUsuario');
$router->post('admin/usuarios/rol/:id', 'AdminController@cambiarRol');

// Gestión de Pedidos (Admin)
$router->get('admin/pedidos', 'AdminController@pedidos');
$router->get('admin/pedidos/detalle/:id', 'AdminController@pedidoDetalle');
$router->post('admin/pedidos/estado/:id', 'AdminController@cambiarEstadoPedido');

// Perfil de Usuario
$router->get('usuario/perfil', 'UsuarioController@perfil');
$router->get('usuario/perfil/editar', 'UsuarioController@editarPerfilForm');
$router->post('usuario/perfil/editar', 'UsuarioController@actualizarPerfil');
