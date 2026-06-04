<?php
/**
 * Clase Router - Enrutador personalizado para Nexus Gaming
 */

class Router {
    private $routes = [];

    /**
     * Registra una ruta GET
     * 
     * @param string $path
     * @param string $controllerAction Formato "ControllerName@method"
     */
    public function get($path, $controllerAction) {
        $this->routes['GET'][$path] = $controllerAction;
    }

    /**
     * Registra una ruta POST
     * 
     * @param string $path
     * @param string $controllerAction Formato "ControllerName@method"
     */
    public function post($path, $controllerAction) {
        $this->routes['POST'][$path] = $controllerAction;
    }

    /**
     * Despacha la solicitud actual haciendo coincidir la URL y el método HTTP
     * 
     * @param string $url URL limpia
     * @param string $method Método HTTP (GET, POST)
     */
    public function dispatch($url, $method) {
        // Normalizar URL (quitar barras al inicio y al final)
        $url = trim($url, '/');
        
        if (!isset($this->routes[$method])) {
            $this->sendNotFound();
            return;
        }

        foreach ($this->routes[$method] as $route => $action) {
            // Normalizar ruta registrada
            $routeNormalized = trim($route, '/');
            
            // Reemplazar patrones dinámicos en la ruta (ej. :id por (\d+))
            $routePattern = preg_replace('/:[a-zA-Z0-9_]+/', '([a-zA-Z0-9_]+)', $routeNormalized);
            $routePattern = '^' . $routePattern . '$';

            if (preg_match('#' . $routePattern . '#', $url, $matches)) {
                array_shift($matches); // Eliminar la coincidencia completa
                $this->executeAction($action, $matches);
                return;
            }
        }

        // Si no se encuentra coincidencia
        $this->sendNotFound();
    }

    /**
     * Carga el controlador y ejecuta la acción con los parámetros proporcionados
     */
    private function executeAction($action, $params = []) {
        list($controllerName, $method) = explode('@', $action);
        
        $controllerFile = ROOT_DIR . "/app/controllers/{$controllerName}.php";
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            if (class_exists($controllerName)) {
                $controller = new $controllerName();
                
                if (method_exists($controller, $method)) {
                    // Pasar parámetros de forma segura
                    call_user_func_array([$controller, $method], $params);
                    return;
                }
            }
        }
        
        $this->sendServerError("El controlador '{$controllerName}' o el método '{$method}' no se pudo resolver.");
    }

    /**
     * Envía una cabecera 404 y muestra la página de error 404 personalizada
     */
    private function sendNotFound() {
        header("HTTP/1.0 404 Not Found");
        
        $pageTitle = "404 - Página no Encontrada";
        
        // Cargar vista 404 estilizada con la estética del sitio
        if (file_exists(ROOT_DIR . "/app/views/layouts/header.php")) {
            require_once ROOT_DIR . "/app/views/layouts/header.php";
            require_once ROOT_DIR . "/app/views/layouts/navbar.php";
            
            echo '
            <main class="error-container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 70vh; padding: 40px 20px; text-align: center;">
                <div class="error-card" style="background: var(--card-bg); padding: 50px; border-radius: 12px; border: 1px solid var(--primary-color); box-shadow: 0 0 20px rgba(30, 144, 255, 0.2); max-width: 500px; width: 100%;">
                    <h1 style="font-size: 5rem; font-family: \'Montserrat\', sans-serif; color: var(--accent-color); margin: 0 0 10px 0; text-shadow: 0 0 10px rgba(0, 255, 127, 0.5);">404</h1>
                    <h2 style="font-size: 1.8rem; margin-bottom: 20px; color: var(--text-color);">GAME OVER</h2>
                    <p style="color: #bbb; line-height: 1.6; margin-bottom: 30px;">La ruta o recurso que estás intentando cargar no existe o no tienes permisos para acceder.</p>
                    <a href="' . BASE_URL . '" class="btn btn-primary" style="display: inline-block; padding: 12px 24px; font-weight: bold; background: var(--primary-color); color: white; border-radius: 6px; text-decoration: none; box-shadow: 0 0 10px rgba(30, 144, 255, 0.4); transition: 0.3s ease;">
                        <i class="fas fa-home"></i> Volver al Inicio
                    </a>
                </div>
            </main>';
            
            require_once ROOT_DIR . "/app/views/layouts/footer.php";
        } else {
            echo "<h1>404 Not Found</h1>";
            echo "<p>La página solicitada no existe.</p>";
        }
    }

    /**
     * Envía una cabecera 500 y muestra un mensaje genérico
     */
    private function sendServerError($debugMessage) {
        header("HTTP/1.0 500 Internal Server Error");
        
        // En producción no mostrar detalles del error
        $showDebug = (ini_get('display_errors') == 1);
        
        echo '
        <div style="background: #111; color: white; font-family: sans-serif; padding: 50px; text-align: center; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <h1 style="color: #ff4757; font-size: 3rem;">Error Interno del Servidor (500)</h1>
            <p style="color: #ccc; font-size: 1.2rem;">Ha ocurrido un problema al procesar su solicitud en el sistema.</p>';
            
        if ($showDebug) {
            echo '<div style="background: #222; border: 1px solid #444; padding: 15px; border-radius: 5px; text-align: left; max-width: 800px; width: 100%; margin-top: 20px; overflow-x: auto; font-family: monospace;">';
            echo '<strong>Debug Error:</strong> ' . htmlspecialchars($debugMessage);
            echo '</div>';
        }
        
        echo '
            <a href="' . BASE_URL . '" style="margin-top: 30px; color: #1e90ff; text-decoration: none; font-weight: bold;">Volver a la Página de Inicio</a>
        </div>';
    }
}
