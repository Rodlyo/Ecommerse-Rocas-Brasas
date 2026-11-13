<?php

require_once __DIR__ . '/../config/db.php';

class Model
{
    protected $db;

    // conexión
    public function __construct()
    {
        $this->db = conectarDB();
    }
}
