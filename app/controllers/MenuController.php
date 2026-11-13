<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Plato.php';

class MenuController extends Controller
{
    // menu
    public function index()
    {
        $platoModelo = new Plato();

        $this->render('menu/index', [
            'activo' => 'menu',
            'platos' => $platoModelo->listarActivos(),
        ]);
    }
}
