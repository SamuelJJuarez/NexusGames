-- ==========================================
-- CREACIÓN DE LA BASE DE DATOS
-- ==========================================

CREATE DATABASE IF NOT EXISTS tienda_gamer
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tienda_gamer;

-- ==========================================
-- TABLA ROLES
-- ==========================================

CREATE TABLE roles(
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30) NOT NULL UNIQUE
);

-- ==========================================
-- TABLA USUARIOS
-- ==========================================

CREATE TABLE usuarios(
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo BOOLEAN DEFAULT TRUE,
    id_rol INT NOT NULL,

    CONSTRAINT fk_usuario_rol
    FOREIGN KEY(id_rol)
    REFERENCES roles(id_rol)
);

-- ==========================================
-- TABLA CATEGORIAS
-- ==========================================

CREATE TABLE categorias(
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT
);

-- ==========================================
-- TABLA PLATAFORMAS
-- ==========================================

CREATE TABLE plataformas(
    id_plataforma INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);

-- ==========================================
-- TABLA PRODUCTOS
-- ==========================================

CREATE TABLE productos(
    id_producto INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,

    precio DECIMAL(10,2) NOT NULL,

    stock INT NOT NULL DEFAULT 0,

    activo BOOLEAN DEFAULT TRUE,

    fecha_alta DATETIME DEFAULT CURRENT_TIMESTAMP,

    id_categoria INT NOT NULL,

    id_plataforma INT NOT NULL,

    CONSTRAINT fk_producto_categoria
    FOREIGN KEY(id_categoria)
    REFERENCES categorias(id_categoria),

    CONSTRAINT fk_producto_plataforma
    FOREIGN KEY(id_plataforma)
    REFERENCES plataformas(id_plataforma)
);

-- ==========================================
-- TABLA IMAGENES PRODUCTO
-- ==========================================

CREATE TABLE imagenes_producto(
    id_imagen INT AUTO_INCREMENT PRIMARY KEY,

    id_producto INT NOT NULL,

    nombre_archivo VARCHAR(255) NOT NULL,

    principal BOOLEAN DEFAULT FALSE,

    CONSTRAINT fk_imagen_producto
    FOREIGN KEY(id_producto)
    REFERENCES productos(id_producto)
    ON DELETE CASCADE
);

-- ==========================================
-- TABLA CARRITOS
-- ==========================================

CREATE TABLE carritos(
    id_carrito INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario INT NOT NULL,

    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_carrito_usuario
    FOREIGN KEY(id_usuario)
    REFERENCES usuarios(id_usuario)
);

-- ==========================================
-- TABLA DETALLE CARRITO
-- ==========================================

CREATE TABLE detalle_carrito(
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,

    id_carrito INT NOT NULL,

    id_producto INT NOT NULL,

    cantidad INT NOT NULL,

    subtotal DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_detalle_carrito
    FOREIGN KEY(id_carrito)
    REFERENCES carritos(id_carrito)
    ON DELETE CASCADE,

    CONSTRAINT fk_detalle_producto
    FOREIGN KEY(id_producto)
    REFERENCES productos(id_producto)
);

-- ==========================================
-- TABLA MÉTODOS DE PAGO
-- ==========================================

CREATE TABLE metodos_pago(
    id_metodo_pago INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
);

-- ==========================================
-- TABLA PEDIDOS
-- ==========================================

CREATE TABLE pedidos(
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario INT NOT NULL,

    id_metodo_pago INT NOT NULL,

    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,

    total DECIMAL(10,2) NOT NULL,

    estado ENUM(
        'Pendiente',
        'Pagado',
        'Enviado',
        'Entregado',
        'Cancelado'
    ) DEFAULT 'Pendiente',

    CONSTRAINT fk_pedido_usuario
    FOREIGN KEY(id_usuario)
    REFERENCES usuarios(id_usuario),

    CONSTRAINT fk_pedido_metodo
    FOREIGN KEY(id_metodo_pago)
    REFERENCES metodos_pago(id_metodo_pago)
);

-- ==========================================
-- TABLA DETALLE PEDIDO
-- ==========================================

CREATE TABLE detalle_pedido(
    id_detalle_pedido INT AUTO_INCREMENT PRIMARY KEY,

    id_pedido INT NOT NULL,

    id_producto INT NOT NULL,

    cantidad INT NOT NULL,

    precio_unitario DECIMAL(10,2) NOT NULL,

    subtotal DECIMAL(10,2) NOT NULL,

    CONSTRAINT fk_detallepedido_pedido
    FOREIGN KEY(id_pedido)
    REFERENCES pedidos(id_pedido)
    ON DELETE CASCADE,

    CONSTRAINT fk_detallepedido_producto
    FOREIGN KEY(id_producto)
    REFERENCES productos(id_producto)
);


-- ==========================================
-- ROLES
-- ==========================================

INSERT INTO roles(nombre)
VALUES
('Administrador'),
('Cliente');

-- ==========================================
-- CATEGORIAS
-- ==========================================

INSERT INTO categorias(nombre, descripcion)
VALUES
('Videojuegos','Juegos físicos y digitales'),
('Consolas','Consolas de videojuegos'),
('Accesorios','Accesorios para gaming');

-- ==========================================
-- PLATAFORMAS
-- ==========================================

INSERT INTO plataformas(nombre)
VALUES
('PlayStation 5'),
('Xbox Series X/S'),
('Nintendo Switch'),
('PC'),
('Multiplataforma');

-- ==========================================
-- MÉTODOS DE PAGO
-- ==========================================

INSERT INTO metodos_pago(nombre)
VALUES
('Tarjeta de Crédito'),
('Tarjeta de Débito'),
('PayPal'),
('Transferencia Bancaria');

ALTER TABLE productos 
ADD COLUMN id_api_externa VARCHAR(50) UNIQUE NULL;

-- ==========================================
-- USUARIOS DE PRUEBA
-- ==========================================
-- Rol 1 es Administrador, Rol 2 es Cliente.
INSERT INTO usuarios(nombre, apellido, correo, password, telefono, id_rol, activo)
VALUES
('Admin', 'Nexus', 'admin@nexus.com', '$2y$10$2orwnmI0FrtotyGVmaxn2uEHuQMkrc.uwsQ/jiFXf4KPyH5pcZV1m', '5512345678', 1, 1),
('Cliente', 'Gamer', 'cliente@nexus.com', '$2y$10$k/yeUdGxbJUO8DFy6bKWOeKNubEZGdumjAWQzSLYti.fRqRd07Xyq', '5598765432', 2, 1);

