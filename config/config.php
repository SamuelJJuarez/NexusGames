<?php
/**
 * Configuración Global de Nexus Gaming
 */

// Iniciar sesión de forma segura si no se ha iniciado
if (session_status() === PHP_SESSION_NONE) {
    // Configuración de cookies de sesión para mayor seguridad
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    
    // Si estamos en un servidor HTTPS, habilitar cookies seguras
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', 1);
    }
    
    session_start();
}

// Credenciales de la Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tienda_gamer');

// Configuración de URLs dinámicas para adaptabilidad en XAMPP y servidores externos
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$domainName = $_SERVER['HTTP_HOST'];
$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

// Limpiar 'public' del final si la petición entra directo por el Front Controller en el directorio public
$baseDir = preg_replace('/\/public$/', '', $scriptName);
$baseDir = rtrim($baseDir, '/');

define('BASE_URL', $protocol . $domainName . $baseDir);
define('ASSETS_URL', BASE_URL . '/public/assets');

// Configuración de Directorios Físicos
define('ROOT_DIR', dirname(__DIR__));
define('UPLOAD_DIR', ROOT_DIR . '/public/assets/img/productos/');

// Límite de carga de archivos (2MB por defecto)
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);

// Habilitar reporte de errores en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * Obtiene la URL completa de una imagen de producto.
 * Soporta tanto URLs absolutas de internet como nombres de archivos locales.
 */
function obtenerUrlImagen($nombre_archivo) {
    if (empty($nombre_archivo)) {
        return ASSETS_URL . '/img/productos/default.png';
    }
    
    // Verificar si es una URL absoluta de internet (http:// o https://)
    if (strpos($nombre_archivo, 'http://') === 0 || strpos($nombre_archivo, 'https://') === 0) {
        // Si es una imagen de eBay, solicitar una resolución mayor (500px) en lugar de la miniatura de 225px
        if (strpos($nombre_archivo, 'ebayimg.com') !== false) {
            $nombre_archivo = preg_replace('/s-l\d+(\.jpg|\.png|\.jpeg|\.gif)/i', 's-l500$1', $nombre_archivo);
        }
        return $nombre_archivo;
    }
    
    return ASSETS_URL . '/img/productos/' . $nombre_archivo;
}

/**
 * Función helper de sanitización básica de entradas de texto.
 */
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        return htmlspecialchars(strip_tags(trim($data)));
    }
}

