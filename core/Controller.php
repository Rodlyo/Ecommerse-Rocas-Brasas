<?php

class Controller
{
    // render
    protected function render($vista, $datos = [])
    {
        extract($datos);
        $rutaVista = __DIR__ . '/../app/views/' . $vista . '.php';

        if (!file_exists($rutaVista)) {
            die('Vista no encontrada: ' . $vista);
        }

        require $rutaVista;
    }

    // redirigir
    protected function redirigir($ruta = '')
    {
        header('Location: ' . BASE_URL . $ruta);
        exit;
    }

    // acceso ($rol puede ser un rol o una lista de roles)
    protected function requerirLogin($rol = null)
    {
        if (empty($_SESSION['usuario_id'])) {
            $this->redirigir('login');
        }

        if ($rol !== null && !in_array($_SESSION['usuario_rol'], (array) $rol, true)) {
            $this->redirigir();
        }
    }

    // avisos entre redirecciones
    protected function flash($tipo, $mensaje)
    {
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    protected function tomarFlash()
    {
        $aviso = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $aviso;
    }

    // csrf
    protected function verificarCsrf()
    {
        $token = $_POST['csrf'] ?? '';

        if (empty($_SESSION['csrf']) || !is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            die('Solicitud no válida. Recarga la página e inténtalo de nuevo.');
        }
    }

    // volver solo a rutas conocidas
    protected function destinoSeguro($ruta, array $permitidas, $porDefecto)
    {
        return in_array($ruta, $permitidas, true) ? $ruta : $porDefecto;
    }
}
