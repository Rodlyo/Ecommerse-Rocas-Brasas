<?php

require_once __DIR__ . '/../../core/Model.php';

class Usuario extends Model
{
    // largo máximo de nombre, correo y contraseña
    const MAX_CARACTERES = 25;

    // quita espacios al inicio/fin y deja uno solo entre palabras ("Juan   Pérez" -> "Juan Pérez")
    public static function limpiarNombre($nombre)
    {
        return preg_replace('/\s+/u', ' ', trim(is_string($nombre) ? $nombre : ''));
    }

    const ROLES = [
        'usuario' => 'Usuario',
        'cocina' => 'Cocina',
        'admin' => 'Admin',
    ];

    // gestión (admin)
    public function listarTodos()
    {
        $stmt = $this->db->query(
            'SELECT u.id, u.nombre, u.dni, u.telefono, u.email, u.rol, u.creado_en,
                    (SELECT COUNT(*) FROM pedidos p WHERE p.usuario_id = u.id) AS pedidos
             FROM usuarios u
             ORDER BY u.id'
        );
        return $stmt->fetchAll();
    }

    public function contarTodos()
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
    }

    public function cambiarRol($id, $rol)
    {
        $stmt = $this->db->prepare('UPDATE usuarios SET rol = :rol WHERE id = :id');
        $stmt->execute(['rol' => $rol, 'id' => $id]);
    }

    // eliminar (devuelve el mensaje de error o null)
    public function eliminar($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM pedidos WHERE usuario_id = :id');
        $stmt->execute(['id' => $id]);

        if ((int) $stmt->fetchColumn() > 0) {
            return 'Este usuario tiene pedidos registrados y no se puede eliminar';
        }

        $stmt = $this->db->prepare('DELETE FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0 ? null : 'El usuario no existe';
    }

    // buscar
    public function buscarPorEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM usuarios WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function buscarPorId($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM usuarios WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // registro
    public function crear($nombre, $dni, $telefono, $email, $passwordHash, $rol = 'usuario')
    {
        $stmt = $this->db->prepare(
            'INSERT INTO usuarios (nombre, dni, telefono, email, password, rol)
             VALUES (:nombre, :dni, :telefono, :email, :password, :rol)'
        );
        $stmt->execute([
            'nombre' => $nombre,
            'dni' => $dni,
            'telefono' => $telefono,
            'email' => $email,
            'password' => $passwordHash,
            'rol' => $rol,
        ]);
    }

    // validar
    public function validar($datos, $id = 0)
    {
        if ($datos['nombre'] === '' || $datos['dni'] === '' || $datos['telefono'] === '' || $datos['email'] === '') {
            return 'Completa todos los campos';
        }

        if ($id === 0 && $datos['password'] === '') {
            return 'Completa todos los campos';
        }

        if (mb_strlen($datos['nombre']) > self::MAX_CARACTERES) {
            return 'El nombre no puede tener más de ' . self::MAX_CARACTERES . ' caracteres';
        }

        if (!preg_match('/^[\p{L} ]+$/u', $datos['nombre'])) {
            return 'El nombre solo puede tener letras y espacios';
        }

        if (!ctype_digit($datos['dni']) || strlen($datos['dni']) !== 8) {
            return 'El DNI debe tener 8 dígitos';
        }

        if (!ctype_digit($datos['telefono']) || strlen($datos['telefono']) !== 9) {
            return 'El teléfono debe tener 9 dígitos';
        }

        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            return 'El correo electrónico no es válido';
        }

        if (mb_strlen($datos['email']) > self::MAX_CARACTERES) {
            return 'El correo no puede tener más de ' . self::MAX_CARACTERES . ' caracteres';
        }

        if ($datos['password'] !== '' && strlen($datos['password']) < 8) {
            return 'La contraseña debe tener al menos 8 caracteres';
        }

        if (mb_strlen($datos['password']) > self::MAX_CARACTERES) {
            return 'La contraseña no puede tener más de ' . self::MAX_CARACTERES . ' caracteres';
        }

        if ($datos['password'] !== $datos['confirmar']) {
            return 'Las contraseñas no coinciden';
        }

        if ($this->existe('email', $datos['email'], $id)) {
            return 'Ese correo ya está registrado';
        }

        if ($this->existe('dni', $datos['dni'], $id)) {
            return 'Ese DNI ya está registrado';
        }

        return null;
    }

    // validar duplicados
    public function existe($campo, $valor, $idExcluir = 0)
    {
        $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE {$campo} = :valor AND id != :id");
        $stmt->execute(['valor' => $valor, 'id' => $idExcluir]);
        return (bool) $stmt->fetch();
    }

    // actualizar perfil
    public function actualizar($id, $nombre, $dni, $telefono, $email, $passwordHash = null)
    {
        $campos = 'nombre = :nombre, dni = :dni, telefono = :telefono, email = :email';
        $datos = ['nombre' => $nombre, 'dni' => $dni, 'telefono' => $telefono, 'email' => $email, 'id' => $id];

        if ($passwordHash !== null) {
            $campos .= ', password = :password';
            $datos['password'] = $passwordHash;
        }

        $stmt = $this->db->prepare("UPDATE usuarios SET {$campos} WHERE id = :id");
        $stmt->execute($datos);
    }
}
