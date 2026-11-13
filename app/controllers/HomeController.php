<?php

require_once __DIR__ . '/../../core/Controller.php';

class HomeController extends Controller
{
    // inicio
    public function index()
    {
        $this->render('home/index', ['activo' => 'inicio']);
    }
}
