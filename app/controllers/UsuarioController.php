<?php
/**
 * Controlador de Usuario - UsuarioController
 * Gestiona el perfil y datos personales de los clientes.
 */

class UsuarioController {

    public function __construct() {
        // Asegurar que el usuario esté autenticado
        if (!isset($_SESSION['autenticado']) || $_SESSION['autenticado'] !== true) {
            $_SESSION['alerta_error'] = "Debe iniciar sesión para ver su perfil.";
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
    }

    /**
     * Muestra la vista de perfil de usuario actual.
     */
    public function perfil() {
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->obtenerPorId($_SESSION['id_usuario']);

        $pageTitle = "Mi Perfil Gamer - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/usuario/perfil.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Muestra el formulario para editar el perfil del cliente.
     */
    public function editarPerfilForm() {
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->obtenerPorId($_SESSION['id_usuario']);

        $pageTitle = "Editar Perfil Gamer - Nexus Gaming";

        require_once ROOT_DIR . '/app/views/layouts/header.php';
        require_once ROOT_DIR . '/app/views/layouts/navbar.php';
        require_once ROOT_DIR . '/app/views/usuario/editar.php';
        require_once ROOT_DIR . '/app/views/layouts/footer.php';
    }

    /**
     * Procesa la actualización de los datos del cliente (POST).
     */
    public function actualizarPerfil() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/usuario/perfil');
            exit;
        }

        $id_usuario = $_SESSION['id_usuario'];
        $nombre = trim($_POST['nombre']);
        $apellido = trim($_POST['apellido']);
        $telefono = trim($_POST['telefono']);
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

        // Validaciones en backend de obligatoriedad
        if (empty($nombre) || empty($apellido)) {
            $_SESSION['alerta_error'] = "Por favor, complete todos los campos obligatorios.";
            header('Location: ' . BASE_URL . '/usuario/perfil/editar');
            exit;
        }

        // Validaciones de longitud máxima
        if (strlen($nombre) > 20) {
            $_SESSION['alerta_error'] = "El nombre no puede exceder los 20 caracteres.";
            header('Location: ' . BASE_URL . '/usuario/perfil/editar');
            exit;
        }

        if (strlen($apellido) > 20) {
            $_SESSION['alerta_error'] = "El apellido no puede exceder los 20 caracteres.";
            header('Location: ' . BASE_URL . '/usuario/perfil/editar');
            exit;
        }

        if (strlen($telefono) > 20) {
            $_SESSION['alerta_error'] = "El teléfono no puede exceder los 20 caracteres.";
            header('Location: ' . BASE_URL . '/usuario/perfil/editar');
            exit;
        }

        // Si se especificó teléfono, verificar formato numérico
        if (!empty($telefono) && !preg_match('/^[0-9]+$/', $telefono)) {
            $_SESSION['alerta_error'] = "El teléfono solo debe contener números.";
            header('Location: ' . BASE_URL . '/usuario/perfil/editar');
            exit;
        }

        // Si se ingresó una nueva contraseña, validarla
        $passCambiada = false;
        if (!empty($password)) {
            $passCambiada = true;
            if (strlen($password) > 50) {
                $_SESSION['alerta_error'] = "La contraseña no puede exceder los 50 caracteres.";
                header('Location: ' . BASE_URL . '/usuario/perfil/editar');
                exit;
            }

            if ($password !== $confirm_password) {
                $_SESSION['alerta_error'] = "Las contraseñas no coinciden.";
                header('Location: ' . BASE_URL . '/usuario/perfil/editar');
                exit;
            }

            // Validar fuerza de la contraseña (las mismas reglas de registro)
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
                $_SESSION['alerta_error'] = "La nueva contraseña requiere: " . implode(', ', $erroresPass) . ".";
                header('Location: ' . BASE_URL . '/usuario/perfil/editar');
                exit;
            }
        }

        $usuarioModel = new Usuario();
        $res = $usuarioModel->actualizarPerfil($id_usuario, $nombre, $apellido, $telefono, $passCambiada ? $password : null);

        if ($res) {
            // Actualizar nombre en la sesión
            $_SESSION['nombre'] = $nombre . ' ' . $apellido;
            $_SESSION['alerta_exito'] = "Perfil actualizado con éxito.";
            header('Location: ' . BASE_URL . '/usuario/perfil');
        } else {
            $_SESSION['alerta_error'] = "Ocurrió un error al guardar los cambios.";
            header('Location: ' . BASE_URL . '/usuario/perfil/editar');
        }
        exit;
    }
}
