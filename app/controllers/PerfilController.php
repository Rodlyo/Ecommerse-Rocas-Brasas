<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Usuario.php';

class PerfilController extends Controller
{
    // perfil
    public function editar()
    {
        $this->requerirLogin();

        $id = $_SESSION['usuario_id'];
        $usuarioModelo = new Usuario();
        $usuario = $usuarioModelo->buscarPorId($id);
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => Usuario::limpiarNombre($_POST['nombre'] ?? ''),
                'dni' => trim($_POST['dni'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'confirmar' => $_POST['confirmar'] ?? '',
            ];

            $usuario = array_merge($usuario, [
                'nombre' => $datos['nombre'],
                'dni' => $datos['dni'],
                'telefono' => $datos['telefono'],
                'email' => $datos['email'],
            ]);

            $error = $usuarioModelo->validar($datos, $id);

            if ($error === null) {
                $passwordHash = $datos['password'] !== '' ? password_hash($datos['password'], PASSWORD_DEFAULT) : null;
                $usuarioModelo->actualizar($id, $datos['nombre'], $datos['dni'], $datos['telefono'], $datos['email'], $passwordHash);
                $_SESSION['usuario_nombre'] = $datos['nombre'];

                $this->redirigir('perfil?actualizado=1');
            }
        }

        $this->render('perfil/editar', [
            'activo' => 'perfil',
            'usuario' => $usuario,
            'error' => $error,
            'actualizado' => isset($_GET['actualizado']),
        ]);
    }
}
