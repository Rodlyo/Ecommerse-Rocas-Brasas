<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/PlatosController.php';
require_once __DIR__ . '/PedidosController.php';

class CocinaController extends Controller
{
    // acceso cocina
    public function __construct()
    {
        $this->requerirLogin('cocina');
    }

    // menu
    public function gestionMenu()
    {
        $this->render('cocina/menu', ['activo' => 'gestion-menu'] + PlatosController::datosVista('gestion-menu'));
    }

    // pedidos
    public function gestionPedidos()
    {
        $this->render('cocina/pedidos', ['activo' => 'gestion-pedidos'] + PedidosController::datosGestion('gestion-pedidos'));
    }
}
