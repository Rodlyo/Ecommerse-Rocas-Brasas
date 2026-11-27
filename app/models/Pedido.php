<?php

require_once __DIR__ . '/../../core/Model.php';

class Pedido extends Model
{
    // opciones del checkout
    const HORAS_RECOJO = [
        'Lo antes posible (20-25 min)',
        'En 30 minutos',
        'En 45 minutos',
        'En 1 hora',
    ];
    const COMPROBANTES = ['Boleta', 'Factura'];
    const METODOS_PAGO = ['Tarjeta', 'Yape/Plin', 'Efectivo'];

    // crear pedido con su detalle y descontar stock (todo o nada)
    // $items: [['plato_id' => int, 'cantidad' => int, 'precio' => float], ...]
    public function crear($usuarioId, array $datos, array $items)
    {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO pedidos (usuario_id, hora_recojo, comprobante, metodo_pago, total)
                 VALUES (:usuario_id, :hora_recojo, :comprobante, :metodo_pago, :total)'
            );
            $stmt->execute([
                'usuario_id' => $usuarioId,
                'hora_recojo' => $datos['hora_recojo'],
                'comprobante' => $datos['comprobante'],
                'metodo_pago' => $datos['metodo_pago'],
                'total' => round($total, 2),
            ]);
            $pedidoId = (int) $this->db->lastInsertId();

            $detalle = $this->db->prepare(
                'INSERT INTO pedido_detalle (pedido_id, plato_id, cantidad, precio_unitario, subtotal)
                 VALUES (:pedido_id, :plato_id, :cantidad, :precio, :subtotal)'
            );
            $stock = $this->db->prepare(
                'UPDATE platos SET stock = stock - :cantidad WHERE id = :id AND stock >= :minimo'
            );

            foreach ($items as $item) {
                $stock->execute([
                    'cantidad' => $item['cantidad'],
                    'id' => $item['plato_id'],
                    'minimo' => $item['cantidad'],
                ]);

                if ($stock->rowCount() === 0) {
                    throw new RuntimeException('Stock insuficiente para "' . $item['nombre'] . '".');
                }

                $detalle->execute([
                    'pedido_id' => $pedidoId,
                    'plato_id' => $item['plato_id'],
                    'cantidad' => $item['cantidad'],
                    'precio' => $item['precio'],
                    'subtotal' => round($item['precio'] * $item['cantidad'], 2),
                ]);
            }

            $this->db->commit();

            return ['id' => $pedidoId, 'total' => round($total, 2)];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
