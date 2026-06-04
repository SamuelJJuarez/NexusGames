<?php
/**
 * Controlador de Autenticación - AuthController
 */

class AuthController {
    
    /**
     * Muestra la vista de inicio de sesión.
     */
    public function showLogin() {
        // Si el usuario ya está autenticado, redirigirlo a donde corresponda
        if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
            $this->redireccionarPorRol();
        }

        $pageTitle = "Iniciar Sesión - Nexus Gaming";
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/auth/login.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Procesa la petición de inicio de sesión (POST).
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        // Validaciones básicas en backend
        if (empty($correo) || empty($password)) {
            $_SESSION['alerta_error'] = "Por favor, complete todos los campos.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->obtenerPorCorreo($correo);

        // Validar credenciales
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Validar si la cuenta está activa
            if (!$usuario['activo']) {
                $_SESSION['alerta_error'] = "Su cuenta ha sido desactivada. Póngase en contacto con el administrador.";
                header('Location: ' . BASE_URL . '/login');
                exit;
            }

            // Inicializar datos en la sesión PHP
            $_SESSION['autenticado'] = true;
            $_SESSION['id_usuario']  = (int)$usuario['id_usuario'];
            $_SESSION['nombre']      = $usuario['nombre'] . ' ' . $usuario['apellido'];
            $_SESSION['correo']      = $usuario['correo'];
            $_SESSION['rol']         = $usuario['rol_nombre']; // "Administrador" o "Cliente"

            $_SESSION['alerta_exito'] = "¡Bienvenido de vuelta, " . $usuario['nombre'] . "!";
            $this->redireccionarPorRol();
        } else {
            $_SESSION['alerta_error'] = "Correo electrónico o contraseña incorrectos.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    /**
     * Muestra la vista de registro.
     */
    public function showRegistro() {
        if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
            $this->redireccionarPorRol();
        }

        // Recuperar y limpiar datos anteriores del formulario si existen
        $oldInput = isset($_SESSION['old_input']) ? $_SESSION['old_input'] : [];
        unset($_SESSION['old_input']);

        $pageTitle = "Crear Cuenta - Nexus Gaming";
        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/auth/registro.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Procesa la petición de registro de nuevos clientes (POST).
     */
    public function registro() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
        $telefono = trim($_POST['telefono']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Guardar inputs en la sesión para repoblar en caso de error
        $_SESSION['old_input'] = [
            'nombre' => $nombre,
            'apellido' => $apellido,
            'correo' => $correo,
            'telefono' => $telefono
        ];

        // Validaciones en backend de existencia
        if (empty($nombre) || empty($apellido) || empty($correo) || empty($password) || empty($confirm_password)) {
            $_SESSION['alerta_error'] = "Por favor, complete todos los campos obligatorios.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        // Validaciones de longitud máxima de campos
        if (strlen($nombre) > 20) {
            $_SESSION['alerta_error'] = "El nombre no puede exceder los 20 caracteres.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if (strlen($apellido) > 20) {
            $_SESSION['alerta_error'] = "El apellido no puede exceder los 20 caracteres.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if (strlen($correo) > 35) {
            $_SESSION['alerta_error'] = "El correo electrónico no puede exceder los 35 caracteres.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if (strlen($telefono) > 20) {
            $_SESSION['alerta_error'] = "El teléfono no puede exceder los 20 caracteres.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if (!empty($telefono) && !preg_match('/^[0-9]+$/', $telefono)) {
            $_SESSION['alerta_error'] = "El teléfono solo debe contener números.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if (strlen($password) > 50) {
            $_SESSION['alerta_error'] = "La contraseña no puede exceder los 50 caracteres.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['alerta_error'] = "El formato de correo electrónico no es válido.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        if ($password !== $confirm_password) {
            $_SESSION['alerta_error'] = "Las contraseñas no coinciden.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        // Validaciones de seguridad de la contraseña
        $erroresPass = [];
        if (strlen($password) < 8) {
            $erroresPass[] = "mínimo 8 caracteres";
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $erroresPass[] = "una mayúscula";
        }
        if (!preg_match('/[a-z]/', $password)) {
            $erroresPass[] = "una minúscula";
        }
        if (!preg_match('/\d/', $password)) {
            $erroresPass[] = "un número";
        }
        if (!preg_match('/[@$!%*?&#.\-_]/', $password)) {
            $erroresPass[] = "un carácter especial (@$!%*?&#.-_)";
        }

        if (!empty($erroresPass)) {
            $_SESSION['alerta_error'] = "La contraseña requiere: " . implode(', ', $erroresPass) . ".";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        $usuarioModel = new Usuario();
        
        // Verificar si el correo ya está registrado
        $existente = $usuarioModel->obtenerPorCorreo($correo);
        if ($existente) {
            $_SESSION['alerta_error'] = "El correo electrónico ya se encuentra registrado.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }

        // Registrar usuario
        $registroExitoso = $usuarioModel->registrar($nombre, $apellido, $correo, $password, $telefono);

        if ($registroExitoso) {
            unset($_SESSION['old_input']); // Limpiar inputs guardados en éxito
            $_SESSION['alerta_exito'] = "Registro completado con éxito. Ahora puede iniciar sesión.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        } else {
            $_SESSION['alerta_error'] = "Ocurrió un error al procesar el registro. Intente nuevamente.";
            header('Location: ' . BASE_URL . '/registro');
            exit;
        }
    }

    /**
     * Cierra de sesión de forma segura.
     */
    public function logout() {
        // Destruir todas las variables de sesión
        $_SESSION = array();

        // Borrar cookie de sesión si existe
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Destruir sesión
        session_destroy();

        // Iniciar sesión nueva solo para alertar de salida
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['alerta_exito'] = "Sesión cerrada de forma segura.";
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    /**
     * Redirecciona al usuario a su ruta por defecto dependiendo de su rol.
     */
    private function redireccionarPorRol() {
        if ($_SESSION['rol'] === 'Administrador') {
            header('Location: ' . BASE_URL . '/admin/dashboard');
        } else {
            header('Location: ' . BASE_URL . '/catalogo');
        }
        exit;
    }
}
