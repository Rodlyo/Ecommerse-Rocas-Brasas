<?php

require_once __DIR__ . '/../../core/Controller.php';

class RecuperarController extends Controller
{
    // recuperar
    public function index()
    {
        $this->render('auth/recuperar');
    }
}
