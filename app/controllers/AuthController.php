<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller
{
    // login
    public function login()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Completa todos los campos';
            } else {
                $usuarioModelo = new Usuario();
                $usuario = $usuarioModelo->buscarPorEmail($email);

                if ($usuario && password_verify($password, $usuario['password'])) {
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_rol'] = $usuario['rol'];

                    $this->redirigir();
                }

                $error = 'Credenciales incorrectas';
            }
        }

        $this->render('auth/login', ['error' => $error]);
    }

    // registro
    public function registro()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'dni' => trim($_POST['dni'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'confirmar' => $_POST['confirmar'] ?? '',
            ];

            $usuarioModelo = new Usuario();
            $error = $usuarioModelo->validar($datos);

            if ($error === null) {
                $usuarioModelo->crear($datos['nombre'], $datos['dni'], $datos['telefono'], $datos['email'], password_hash($datos['password'], PASSWORD_DEFAULT));
                $this->redirigir('login');
            }
        }

        $this->render('auth/registro', ['error' => $error]);
    }

    // logout
    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        $this->redirigir();
    }
}
