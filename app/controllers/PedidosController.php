<?php

require_once __DIR__ . '/../../core/Controller.php';

class PedidosController extends Controller
{
    // pedidos
    public function index()
    {
        $this->render('usuario/pedidos', [
            'activo' => 'pedidos',
            'logueado' => !empty($_SESSION['usuario_id']),
        ]);
    }
}
