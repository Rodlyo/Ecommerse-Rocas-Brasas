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

    // acceso
    protected function requerirLogin($rol = null)
    {
        if (empty($_SESSION['usuario_id'])) {
            $this->redirigir('login');
        }

        if ($rol !== null && $_SESSION['usuario_rol'] !== $rol) {
            $this->redirigir();
        }
    }
}
