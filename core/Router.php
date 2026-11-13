<?php

class Router
{
    private $rutasGet = [];
    private $rutasPost = [];

    // registrar rutas
    public function get($ruta, $callback)
    {
        $this->rutasGet[trim($ruta, '/')] = $callback;
    }

    public function post($ruta, $callback)
    {
        $this->rutasPost[trim($ruta, '/')] = $callback;
    }

    // resolver ruta
    public function resolver($url, $metodo)
    {
        $url = trim(parse_url($url, PHP_URL_PATH), '/');
        $rutas = $metodo === 'POST' ? $this->rutasPost : $this->rutasGet;

        if (!array_key_exists($url, $rutas)) {
            http_response_code(404);
            echo 'Página no encontrada';
            return;
        }

        [$controlador, $accion] = $rutas[$url];
        $instancia = new $controlador();
        $instancia->$accion();
    }
}
