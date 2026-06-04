<?php
/**
 * Front Controller - Punto de Entrada Único
 */

// Cargar la configuración global
require_once dirname(__DIR__) . '/config/config.php';

// Cargar el enrutador
require_once dirname(__DIR__) . '/config/Router.php';

// Configurar Autoloader para clases (Controladores, Modelos y Helpers)
spl_autoload_register(function ($class) {
    // Lista de directorios donde se buscarán las clases
    $directories = [
        dirname(__DIR__) . '/app/controllers/',
        dirname(__DIR__) . '/app/models/',
        dirname(__DIR__) . '/config/'
    ];

    foreach ($directories as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Instanciar el Enrutador
$router = new Router();

// Cargar las definiciones de rutas
require_once dirname(__DIR__) . '/routes/web.php';
require_once dirname(__DIR__) . '/routes/api.php';

// Obtener la URL solicitada limpia
$url = isset($_GET['url']) ? $_GET['url'] : '';

// Limpiar la URL de parámetros GET adicionales (ya que se acceden por $_GET)
$urlParsed = parse_url($url, PHP_URL_PATH);
$urlClean = $urlParsed ? $urlParsed : '';

// Obtener el método HTTP de la petición
$method = $_SERVER['REQUEST_METHOD'];

// Despachar la petición al controlador correspondiente
$router->dispatch($urlClean, $method);
