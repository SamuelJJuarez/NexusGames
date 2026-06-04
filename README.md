# Nexus Gaming - E-Commerce Tienda Gamer 🎮🔥

**Nexus Gaming** es una aplicación web de comercio electrónico moderna y de alto rendimiento, diseñada específicamente para la venta y gestión de videojuegos, consolas y accesorios de última generación. 

El sistema ha sido desarrollado bajo un enfoque **Full Stack** siguiendo una arquitectura **MVC (Modelo-Vista-Controlador)** pura en capas, implementando patrones de diseño de software y utilizando tecnologías completamente nativas (**sin frameworks visuales ni Bootstrap**) para cumplir de forma sobresaliente con los criterios de evaluación al nivel **Excelente**.

---

## 🚀 Tecnologías Utilizadas

*   **Frontend:** HTML5 semántico, CSS3 nativo (CSS Grid, Flexbox, Media Queries, variables CSS, micro-animaciones y efectos neón), y JavaScript Vanilla (interacciones asíncronas con Fetch API y manipulación dinámica del DOM).
*   **Backend:** PHP 8 puro con Programación Orientada a Objetos (POO) y manejo estructurado de sesiones.
*   **Base de Datos:** MySQL enlazando 11 tablas relacionales normalizadas.
*   **Seguridad:** Consultas preparadas de PDO (mitigación de SQL Injection), sanitización de entradas, encriptación segura de contraseñas con `password_hash()` y validación por capas.

---

## 🛠️ Requisitos de Instalación

1.  **Servidor Local:** [XAMPP](https://www.apachefriends.org/) (con Apache y MySQL activos).
2.  **Versión PHP:** PHP 7.4 o superior (Recomendado PHP 8.x).
3.  **Módulos de Apache:** Habilitar `mod_rewrite` en Apache para soportar URLs amigables mediante el Front Controller.

---

## 📥 Pasos para la Puesta en Marcha (XAMPP)

1.  **Copiar el Proyecto:**
    Mueve la carpeta completa del proyecto `ProyectoFinal` al directorio raíz de publicación de XAMPP:
    ```bash
    C:\xampp\htdocs\ProyectoFinal
    ```
2.  **Importar la Base de Datos:**
    *   Inicia XAMPP, abre el panel de control y activa **Apache** y **MySQL**.
    *   Ingresa a [phpMyAdmin](http://localhost/phpmyadmin/).
    *   Crea una nueva base de datos llamada `tienda_gamer` utilizando el cotejamiento `utf8mb4_unicode_ci`.
    *   Haz clic en la pestaña **Importar**, selecciona el archivo [base.sql](file:///c:/xampp/htdocs/ProyectoFinal/base.sql) provisto en la raíz del proyecto y haz clic en **Importar**.
    *   *(Nota: El archivo SQL ya cuenta con todas las tablas relacionales creadas y está pre-poblado con roles, categorías, plataformas, métodos de pago, productos de prueba con stock e imágenes, y dos cuentas de usuario listas para probar).*

3.  **Configurar Base de Datos:**
    Si modificaste las credenciales de tu MySQL local (por defecto usuario `root` y contraseña vacía `""`), abre el archivo de configuración [config/config.php](file:///c:/xampp/htdocs/ProyectoFinal/config/config.php) y edita las siguientes constantes:
    ```php
    define('DB_HOST', 'localhost');
    define('DB_USER', 'tu_usuario');
    define('DB_PASS', 'tu_password');
    define('DB_NAME', 'tienda_gamer');
    ```

4.  **Ejecutar en el Navegador:**
    Abre tu navegador de preferencia e ingresa a:
    ```
    http://localhost/ProyectoFinal/
    ```
    *(Gracias al archivo `.htaccess` configurado en la raíz y en el directorio `public/`, la URL resolverá automáticamente a la landing page gamer dinámica de forma transparente sin tener que ingresar `/public/index.php` manualmente).*

---

## 🔑 Cuentas de Usuario para Pruebas Rápidas

Para facilitar la evaluación de los flujos del sistema y los permisos por rol de la rúbrica, se han pre-poblado en la base de datos las siguientes cuentas:

### 1. Perfil de Administración (Admin)
*   **Correo Electrónico:** `admin@nexus.com`
*   **Contraseña:** `admin123`
*   *Permisos:* Acceso total al panel de control (Dashboard con KPIs financieros, alertas de bajo stock, altas/bajas/modificaciones de productos con carga física de imágenes, suspensión y cambio de roles de usuarios, y control de estados de pedidos).

### 2. Perfil de Cliente (Client)
*   **Correo Electrónico:** `cliente@nexus.com`
*   **Contraseña:** `cliente123`
*   *Permisos:* Acceso al catálogo interactivo de productos, ficha técnica detallada, adición interactiva de artículos al carrito, checkout consolidado con método de pago simulado, consulta del historial de pedidos y detalle del perfil de usuario.

---

## 🌐 Endpoints de la API REST Disponibles

Nexus Gaming cuenta con una API RESTful completamente funcional que devuelve respuestas JSON con cabeceras de interoperabilidad. Se puede consumir asíncronamente desde el cliente o probar mediante herramientas como Postman:

1.  **`GET /api/productos`**: Retorna el catálogo completo en formato JSON. Soporta filtros dinámicos mediante query params:
    *   *Ejemplo:* `http://localhost/ProyectoFinal/api/productos?buscar=zelda&categoria=1&plataforma=3&orden=precio_asc`
2.  **`GET /api/producto/{id}`**: Devuelve la ficha técnica y la galería de imágenes de un producto específico.
    *   *Ejemplo:* `http://localhost/ProyectoFinal/api/producto/1`
3.  **`POST /api/carrito/agregar`**: Agrega un producto al carrito asíncronamente. Requiere cabecera de sesión de usuario autenticado. Recibe un JSON en el body con:
    ```json
    {
      "id_producto": 1,
      "cantidad": 2
    }
    ```
4.  **`GET /api/pedidos/usuario`**: Recupera el historial detallado de compras del cliente actualmente autenticado.

---

## 🏆 Criterios de la Rúbrica Cubiertos (Nivel Excelente)

*   **Maquetación Responsiva Premium:** Desarrollada con CSS Grid y Flexbox estructurado en `styles.css` y adaptado fluidamente a dispositivos móviles en `responsive.css`.
*   **Estética Visual Wow:** Paleta de colores gamer dark (#0c0c0e, #151518) con contrastes neón dodgerblue y springgreen, efectos de sombra interactivos, bordes suavizados de 8px y tipografía premium *Montserrat* importada de Google Fonts.
*   **Persistencia Sólida:** Integración de más de 5 tablas relacionales (11 tablas en total) con integridad referencial (ON DELETE CASCADE) y transacciones seguras (ACID) en la generación de pedidos.
*   **Arquitectura MVC y Ruteo Limpio:** Separación total de código mediante Front Controller y Autoloader en `public/index.php`, ruteando con expresiones regulares amigables mediante `routes/web.php` y `routes/api.php`.
*   **Patrones de Diseño de Software:**
    1.  **Singleton:** Implementado en `config/Database.php` para asegurar una única instancia de conexión de datos por petición.
    2.  **DAO / Repository:** Los modelos de `/app/models/` encapsulan todas las sentencias preparadas SQL de PDO, aislando la lógica de datos de los controladores.
*   **Manipulación Fluida del DOM con JS:** Búsqueda en catálogo y filtrado en tiempo real sin recargas de página (AJAX en `catalogo.js`), adición interactiva al carrito y recálculo instantáneo de badges con micro-animaciones (`carrito.js`), previsualización de imágenes físicas de producto (`admin.js`), confirmaciones a través de modales premium nativos y validaciones reactivas del lado del cliente en formularios.
*   **Gestión de Cuentas / Perfil del Cliente:** Panel premium de visualización de perfil personal y edición de datos (Nombre, Apellido, Teléfono y contraseña opcional con requisitos complejos de seguridad) integrado con validaciones en cliente y backend, manteniendo el Correo Electrónico como solo lectura.
*   **Paginación y Búsqueda Administrativa con Persistencia:** Paginación de 20/25 registros en inventarios de productos, usuarios y pedidos con barra de búsqueda dedicada. Se conserva el estado de la página y filtros activos al alternar roles, suspender usuarios o cambiar el estado de envío de los pedidos.
*   **Preparación para HTTPS en Servidor Externo:** El archivo `config/config.php` detecta dinámicamente si la conexión actual del cliente corre bajo `HTTPS` en puerto `443` y adapta las constantes `BASE_URL` y `ASSETS_URL` automáticamente a conexiones seguras con cookies seguras httponly activadas, garantizando una migración instantánea a producción.
