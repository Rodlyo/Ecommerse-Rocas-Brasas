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
    const ESTADOS = ['Activo', 'Inactivo'];

    // menu
    public function listarActivos()
    {
        $stmt = $this->db->query("SELECT * FROM platos WHERE estado = 'Activo' ORDER BY categoria, nombre");
        return $stmt->fetchAll();
    }

    // gestión
    public function listarTodos()
    {
        $stmt = $this->db->query('SELECT * FROM platos ORDER BY id');
        return $stmt->fetchAll();
    }

    public function contarActivos()
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM platos WHERE estado = 'Activo'")->fetchColumn();
    }

    public function buscarPorId($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM platos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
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

    // validar (devuelve el mensaje de error o null)
    public function validar($datos)
    {
        if ($datos['nombre'] === '' || $datos['stock'] === '' || $datos['precio'] === '') {
            return 'Completa nombre, stock y precio';
        }

        if (mb_strlen($datos['nombre']) > 100) {
            return 'El nombre no puede pasar de 100 caracteres';
        }

        if (!array_key_exists($datos['categoria'], self::CATEGORIAS)) {
            return 'Elige una categoría';
        }

        if (!in_array($datos['estado'], self::ESTADOS, true)) {
            return 'El estado no es válido';
        }

        if (filter_var($datos['stock'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) === false) {
            return 'El stock debe ser un número entero mayor o igual a 0';
        }

        if (!is_numeric($datos['precio']) || (float) $datos['precio'] <= 0 || (float) $datos['precio'] >= 100000) {
            return 'El precio debe ser un número mayor que 0';
        }

        if (mb_strlen($datos['descripcion']) > 255) {
            return 'La descripción no puede pasar de 255 caracteres';
        }

        if ($datos['imagen'] !== '') {
            $esUrl = filter_var($datos['imagen'], FILTER_VALIDATE_URL)
                && preg_match('#^https?://#i', $datos['imagen']);

            if (!$esUrl || strlen($datos['imagen']) > 255) {
                return 'La imagen debe ser una URL válida (http o https)';
            }
        }

        return null;
    }

    public function crear($datos)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO platos (nombre, categoria, stock, estado, precio, descripcion, imagen)
             VALUES (:nombre, :categoria, :stock, :estado, :precio, :descripcion, :imagen)'
        );
        $stmt->execute($this->parametros($datos));
    }

    public function actualizar($id, $datos)
    {
        $stmt = $this->db->prepare(
            'UPDATE platos SET nombre = :nombre, categoria = :categoria, stock = :stock, estado = :estado,
             precio = :precio, descripcion = :descripcion, imagen = :imagen WHERE id = :id'
        );
        $stmt->execute($this->parametros($datos) + ['id' => $id]);
    }

    // eliminar (devuelve el mensaje de error o null)
    public function eliminar($id)
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM pedido_detalle WHERE plato_id = :id');
        $stmt->execute(['id' => $id]);

        if ((int) $stmt->fetchColumn() > 0) {
            return 'Este plato tiene pedidos registrados; márcalo como Inactivo en lugar de eliminarlo';
        }

        $stmt = $this->db->prepare('DELETE FROM platos WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0 ? null : 'El plato no existe';
    }

    private function parametros($datos)
    {
        return [
            'nombre' => $datos['nombre'],
            'categoria' => $datos['categoria'],
            'stock' => (int) $datos['stock'],
            'estado' => $datos['estado'],
            'precio' => round((float) $datos['precio'], 2),
            'descripcion' => $datos['descripcion'] === '' ? null : $datos['descripcion'],
            'imagen' => $datos['imagen'] === '' ? null : $datos['imagen'],
        ];
    }
}
