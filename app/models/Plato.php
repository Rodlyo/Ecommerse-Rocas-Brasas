<?php

require_once __DIR__ . '/../../core/Model.php';

class Plato extends Model
{
    // menu
    public function listarActivos()
    {
        $stmt = $this->db->query("SELECT * FROM platos WHERE estado = 'Activo' ORDER BY nombre");
        return $stmt->fetchAll();
    }
}
