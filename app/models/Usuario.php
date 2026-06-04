<?php
/**
 * Modelo Usuario - Acceso a Datos (DAO)
 */

class Usuario {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Busca un usuario por su ID.
     */
    public function obtenerPorId($id) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.id_usuario = :id LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Busca un usuario por su correo electrónico.
     */
    public function obtenerPorCorreo($correo) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                WHERE u.correo = :correo LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['correo' => $correo]);
        return $stmt->fetch();
    }

    /**
     * Registra un nuevo usuario en el sistema.
     * Encripta la contraseña de forma segura.
     */
    public function registrar($nombre, $apellido, $correo, $password, $telefono) {
        // Encriptar la contraseña
        $hashPassword = password_hash($password, PASSWORD_BCRYPT);
        
        // Obtener el ID del rol "Cliente" por defecto
        $sqlRol = "SELECT id_rol FROM roles WHERE nombre = 'Cliente' LIMIT 1";
        $stmtRol = $this->db->query($sqlRol);
        $rol = $stmtRol->fetch();
        $idRolCliente = $rol ? $rol['id_rol'] : 2; // Fallback a 2 si no se encuentra
        
        $sql = "INSERT INTO usuarios (nombre, apellido, correo, password, telefono, id_rol) 
                VALUES (:nombre, :apellido, :correo, :password, :telefono, :id_rol)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nombre'   => htmlspecialchars(strip_tags($nombre)),
            'apellido' => htmlspecialchars(strip_tags($apellido)),
            'correo'   => filter_var($correo, FILTER_SANITIZE_EMAIL),
            'password' => $hashPassword,
            'telefono' => htmlspecialchars(strip_tags($telefono)),
            'id_rol'   => $idRolCliente
        ]);
    }

    /**
     * Obtiene todos los usuarios (para administración).
     */
    public function obtenerTodos() {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                ORDER BY u.fecha_registro DESC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Activa o desactiva la cuenta de un usuario.
     */
    public function actualizarEstado($id, $activo) {
        $sql = "UPDATE usuarios SET activo = :activo WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'activo' => $activo ? 1 : 0,
            'id'     => $id
        ]);
    }

    /**
     * Cambia el rol de un usuario.
     */
    public function actualizarRol($id, $id_rol) {
        $sql = "UPDATE usuarios SET id_rol = :id_rol WHERE id_usuario = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id_rol' => $id_rol,
            'id'     => $id
        ]);
    }

    /**
     * Obtiene el número total de usuarios registrados.
     */
    public function obtenerTotalUsuarios() {
        $sql = "SELECT COUNT(*) as total FROM usuarios";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }

    /**
     * Actualiza la información personal de un usuario.
     * Si se proporciona una contraseña, se actualiza encriptándola de nuevo.
     */
    public function actualizarPerfil($id, $nombre, $apellido, $telefono, $password = null) {
        if (!empty($password)) {
            $hashPassword = password_hash($password, PASSWORD_BCRYPT);
            $sql = "UPDATE usuarios SET nombre = :nombre, apellido = :apellido, telefono = :telefono, password = :password WHERE id_usuario = :id";
            $params = [
                'nombre'   => htmlspecialchars(strip_tags($nombre)),
                'apellido' => htmlspecialchars(strip_tags($apellido)),
                'telefono' => htmlspecialchars(strip_tags($telefono)),
                'password' => $hashPassword,
                'id'       => $id
            ];
        } else {
            $sql = "UPDATE usuarios SET nombre = :nombre, apellido = :apellido, telefono = :telefono WHERE id_usuario = :id";
            $params = [
                'nombre'   => htmlspecialchars(strip_tags($nombre)),
                'apellido' => htmlspecialchars(strip_tags($apellido)),
                'telefono' => htmlspecialchars(strip_tags($telefono)),
                'id'       => $id
            ];
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Obtiene los usuarios aplicando filtros de búsqueda (nombre/correo), limit y offset.
     */
    public function obtenerTodosAdmin($filtros = [], $limit = 20, $offset = 0) {
        $sql = "SELECT u.*, r.nombre as rol_nombre 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['buscar'])) {
            $sql .= " AND (u.nombre LIKE :buscar1 OR u.apellido LIKE :buscar2 OR u.correo LIKE :buscar3 OR CONCAT(u.nombre, ' ', u.apellido) LIKE :buscar4)";
            $params['buscar1'] = '%' . $filtros['buscar'] . '%';
            $params['buscar2'] = '%' . $filtros['buscar'] . '%';
            $params['buscar3'] = '%' . $filtros['buscar'] . '%';
            $params['buscar4'] = '%' . $filtros['buscar'] . '%';
        }
        
        $sql .= " ORDER BY u.fecha_registro DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Cuenta el total de usuarios aplicando filtros de búsqueda (nombre/correo).
     */
    public function contarTodosAdmin($filtros = []) {
        $sql = "SELECT COUNT(*) as total 
                FROM usuarios u 
                JOIN roles r ON u.id_rol = r.id_rol 
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filtros['buscar'])) {
            $sql .= " AND (u.nombre LIKE :buscar1 OR u.apellido LIKE :buscar2 OR u.correo LIKE :buscar3 OR CONCAT(u.nombre, ' ', u.apellido) LIKE :buscar4)";
            $params['buscar1'] = '%' . $filtros['buscar'] . '%';
            $params['buscar2'] = '%' . $filtros['buscar'] . '%';
            $params['buscar3'] = '%' . $filtros['buscar'] . '%';
            $params['buscar4'] = '%' . $filtros['buscar'] . '%';
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ? (int)$result['total'] : 0;
    }
}
