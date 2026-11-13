<?php

require_once __DIR__ . '/../../core/Controller.php';

class CocinaController extends Controller
{
    // cocina
    public function gestionMenu()
    {
        $this->requerirLogin('cocina');

        $this->render('cocina/menu', ['activo' => 'gestion-menu']);
    }
}
