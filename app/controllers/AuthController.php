<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/LimiteLogin.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller
{
    // login (con límite de intentos: 5 fallos -> 5 minutos de bloqueo)
    public function login()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Completa todos los campos';
            } elseif (($segundos = LimiteLogin::segundosBloqueado($email)) > 0) {
                // bloqueado: no se revisa la contraseña, aunque sea correcta
                $minutos = (int) ceil($segundos / 60);
                $error = 'Demasiados intentos fallidos. Vuelve a intentarlo en ' . $minutos . ($minutos === 1 ? ' minuto' : ' minutos');
            } else {
                $usuarioModelo = new Usuario();
                $usuario = $usuarioModelo->buscarPorEmail($email);

                if ($usuario && password_verify($password, $usuario['password'])) {
                    LimiteLogin::limpiar($email);
                    session_regenerate_id(true);

                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                    $_SESSION['usuario_rol'] = $usuario['rol'];

                    $this->redirigir();
                }

                $intentos = LimiteLogin::registrarFallo($email);
                $quedan = LimiteLogin::MAX_INTENTOS - $intentos;

                if ($quedan <= 0) {
                    $error = 'Demasiados intentos fallidos. Bloqueado por ' . (LimiteLogin::SEGUNDOS_BLOQUEO / 60) . ' minutos';
                } else {
                    $error = 'Correo o contraseña incorrectos. Te ' . ($quedan === 1 ? 'queda 1 intento' : 'quedan ' . $quedan . ' intentos');
                }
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
                'nombre' => Usuario::limpiarNombre($_POST['nombre'] ?? ''),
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
