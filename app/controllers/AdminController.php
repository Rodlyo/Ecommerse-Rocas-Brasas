<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/PlatosController.php';
require_once __DIR__ . '/PedidosController.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Plato.php';
require_once __DIR__ . '/../models/Pedido.php';

class AdminController extends Controller
{
    // acceso admin
    public function __construct()
    {
        $this->requerirLogin('admin');
    }

    // inicio (dashboard con datos reales)
    public function inicio()
    {
        $pedidoModelo = new Pedido();

        $this->render('admin/inicio', [
            'activo' => 'inicio',
            'resumen' => $pedidoModelo->resumenHoy(),
            'usuarios' => (new Usuario())->contarTodos(),
            'platosActivos' => (new Plato())->contarActivos(),
            'ventasSemana' => $pedidoModelo->ventasUltimosDias(7),
            'masVendidos' => $pedidoModelo->masVendidos(5),
            'recientes' => $pedidoModelo->recientes(5),
        ]);
    }

    // usuarios
    public function usuarios()
    {
        $usuarioModelo = new Usuario();

        // si falló la validación, se recupera lo escrito; si no, el usuario de ?editar=id
        $editando = $_SESSION['form_usuario'] ?? null;
        unset($_SESSION['form_usuario']);

        if ($editando === null && isset($_GET['editar'])) {
            $id = filter_var($_GET['editar'], FILTER_VALIDATE_INT);
            $editando = $id ? ($usuarioModelo->buscarPorId($id) ?: null) : null;
        }

        $this->render('admin/usuarios', [
            'activo' => 'usuarios',
            'usuarios' => $usuarioModelo->listarTodos(),
            'roles' => Usuario::ROLES,
            'editando' => $editando,
            'aviso' => $this->tomarFlash(),
        ]);
    }

    // crear o actualizar usuario
    public function guardarUsuario()
    {
        $this->verificarCsrf();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
        $datos = [
            'nombre' => Usuario::limpiarNombre($_POST['nombre'] ?? ''),
            'dni' => trim($_POST['dni'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirmar' => $_POST['confirmar'] ?? '',
        ];
        $rol = $_POST['rol'] ?? '';

        $usuarioModelo = new Usuario();
        $error = $usuarioModelo->validar($datos, $id);

        if ($error === null && !array_key_exists($rol, Usuario::ROLES)) {
            $error = 'Selecciona un rol';
        }

        if ($error === null && $id && !$usuarioModelo->buscarPorId($id)) {
            $error = 'El usuario no existe';
        }

        // el admin no puede quitarse su propio rol (evita quedarse sin acceso)
        if ($error === null && $id === (int) $_SESSION['usuario_id'] && $rol !== 'admin') {
            $error = 'No puedes quitarte el rol de admin a ti mismo';
        }

        if ($error !== null) {
            // conservar lo escrito (sin contraseñas)
            $_SESSION['form_usuario'] = [
                'id' => $id,
                'nombre' => $datos['nombre'],
                'dni' => $datos['dni'],
                'telefono' => $datos['telefono'],
                'email' => $datos['email'],
                'rol' => $rol,
            ];
            $this->flash('error', $error);
            $this->redirigir('admin/usuarios');
        }

        $passwordHash = $datos['password'] !== '' ? password_hash($datos['password'], PASSWORD_DEFAULT) : null;

        if ($id) {
            $usuarioModelo->actualizar($id, $datos['nombre'], $datos['dni'], $datos['telefono'], $datos['email'], $passwordHash);
            $usuarioModelo->cambiarRol($id, $rol);

            if ($id === (int) $_SESSION['usuario_id']) {
                $_SESSION['usuario_nombre'] = $datos['nombre'];
            }

            $this->flash('exito', 'Usuario "' . $datos['nombre'] . '" actualizado');
        } else {
            $usuarioModelo->crear($datos['nombre'], $datos['dni'], $datos['telefono'], $datos['email'], $passwordHash, $rol);
            $this->flash('exito', 'Usuario "' . $datos['nombre'] . '" registrado');
        }

        $this->redirigir('admin/usuarios');
    }

    // eliminar usuario
    public function eliminarUsuario()
    {
        $this->verificarCsrf();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

        if (!$id) {
            $error = 'El usuario no existe';
        } elseif ($id === (int) $_SESSION['usuario_id']) {
            $error = 'No puedes eliminar tu propia cuenta';
        } else {
            $error = (new Usuario())->eliminar($id);
        }

        $this->flash($error ? 'error' : 'exito', $error ?? 'Usuario eliminado');
        $this->redirigir('admin/usuarios');
    }

    // menu
    public function menu()
    {
        $this->render('admin/menu', ['activo' => 'menu'] + PlatosController::datosVista('admin/menu'));
    }

    // pedidos
    public function pedidos()
    {
        $this->render('admin/pedidos', ['activo' => 'pedidos'] + PedidosController::datosGestion('admin/pedidos'));
    }
}
