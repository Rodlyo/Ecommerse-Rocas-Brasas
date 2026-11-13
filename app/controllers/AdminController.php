<?php

require_once __DIR__ . '/../../core/Controller.php';

class AdminController extends Controller
{
    // acceso admin
    public function __construct()
    {
        $this->requerirLogin('admin');
    }

    // inicio
    public function inicio()
    {
        $this->render('admin/inicio', ['activo' => 'inicio']);
    }

    // usuarios
    public function usuarios()
    {
        $this->render('admin/usuarios', ['activo' => 'usuarios']);
    }

    // menu
    public function menu()
    {
        $this->render('admin/menu', ['activo' => 'menu']);
    }

    // configuracion
    public function configuracion()
    {
        $this->render('admin/panel', [
            'activo' => 'configuracion',
            'seccion' => 'Configuración',
            'grupo' => 'Administración',
        ]);
    }
}
