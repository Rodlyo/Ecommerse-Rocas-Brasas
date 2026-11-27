<?php

require_once __DIR__ . '/../../core/Model.php';

class Plato extends Model
{
    // categorías (mismo orden que el ENUM de la BD)
    const CATEGORIAS = [
        'pollos' => 'Pollos a la Brasa',
        'parrillas' => 'Parrillas',
        'entradas' => 'Entradas',
        'criollos' => 'Platos Criollos',
        'guarniciones' => 'Guarniciones',
        'bebidas' => 'Bebidas',
    ];

    // menu
    public function listarActivos()
    {
        $stmt = $this->db->query("SELECT * FROM platos WHERE estado = 'Activo' ORDER BY categoria, nombre");
        return $stmt->fetchAll();
    }

    // carrito: platos activos indexados por id
    public function buscarActivosPorIds(array $ids)
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if (empty($ids)) {
            return [];
        }

        $marcas = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare("SELECT * FROM platos WHERE estado = 'Activo' AND id IN ($marcas)");
        $stmt->execute($ids);

        $platos = [];
        foreach ($stmt->fetchAll() as $plato) {
            $platos[(int) $plato['id']] = $plato;
        }

        return $platos;
    }
}
