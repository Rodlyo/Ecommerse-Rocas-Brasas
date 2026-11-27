<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Plato.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Pedido.php';

class MenuController extends Controller
{
    // menu
    public function index()
    {
        $platoModelo = new Plato();
        $cliente = null;

        if (!empty($_SESSION['usuario_id'])) {
            $cliente = (new Usuario())->buscarPorId($_SESSION['usuario_id']) ?: null;
        }

        $this->render('menu/index', [
            'activo' => 'menu',
            'platos' => $platoModelo->listarActivos(),
            'categorias' => Plato::CATEGORIAS,
            'cliente' => $cliente,
            'horasRecojo' => Pedido::HORAS_RECOJO,
            'comprobantes' => Pedido::COMPROBANTES,
            'metodosPago' => Pedido::METODOS_PAGO,
        ]);
    }
}
