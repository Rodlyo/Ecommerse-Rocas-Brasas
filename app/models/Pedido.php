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

    // estado actual => estados a los que puede pasar
    const TRANSICIONES = [
        'Pendiente' => ['Preparando', 'Cancelado'],
        'Preparando' => ['Listo', 'Cancelado'],
        'Listo' => ['Entregado'],
        'Entregado' => [],
        'Cancelado' => [],
    ];

    // pestañas de la vista de gestión
    const VISTAS = [
        'activos' => ['Pendiente', 'Preparando', 'Listo'],
        'entregados' => ['Entregado'],
        'cancelados' => ['Cancelado'],
        'todos' => ['Pendiente', 'Preparando', 'Listo', 'Entregado', 'Cancelado'],
    ];

    // gestión: pedidos con datos del cliente
    public function listar(array $estados)
    {
        if (empty($estados)) {
            return [];
        }

        $marcas = implode(',', array_fill(0, count($estados), '?'));
        $orden = $estados === self::VISTAS['activos'] ? 'p.creado_en ASC' : 'p.creado_en DESC';

        $stmt = $this->db->prepare(
            "SELECT p.*, u.nombre AS cliente, u.telefono
             FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id
             WHERE p.estado IN ($marcas)
             ORDER BY $orden
             LIMIT 200"
        );
        $stmt->execute(array_values($estados));

        return $this->adjuntarItems($stmt->fetchAll());
    }

    // mis pedidos
    public function listarPorUsuario($usuarioId)
    {
        $stmt = $this->db->prepare('SELECT * FROM pedidos WHERE usuario_id = :id ORDER BY creado_en DESC, id DESC');
        $stmt->execute(['id' => $usuarioId]);

        return $this->adjuntarItems($stmt->fetchAll());
    }

    // cambiar estado; con $soloUsuarioId, el cliente solo cancela sus pedidos pendientes
    // devuelve el mensaje de error o null
    public function cambiarEstado($id, $nuevo, $soloUsuarioId = null)
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare('SELECT * FROM pedidos WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $pedido = $stmt->fetch();

            if (!$pedido || ($soloUsuarioId !== null && (int) $pedido['usuario_id'] !== (int) $soloUsuarioId)) {
                $this->db->rollBack();
                return 'El pedido no existe';
            }

            if ($soloUsuarioId !== null && ($pedido['estado'] !== 'Pendiente' || $nuevo !== 'Cancelado')) {
                $this->db->rollBack();
                return 'Este pedido ya se está preparando y no se puede cancelar. Comunícate con el local.';
            }

            if (!in_array($nuevo, self::TRANSICIONES[$pedido['estado']] ?? [], true)) {
                $this->db->rollBack();
                return 'El pedido #' . $id . ' está ' . $pedido['estado'] . ' y no puede pasar a ' . $nuevo;
            }

            if ($nuevo === 'Cancelado') {
                $stmt = $this->db->prepare(
                    'UPDATE platos p JOIN pedido_detalle d ON d.plato_id = p.id
                     SET p.stock = p.stock + d.cantidad
                     WHERE d.pedido_id = :id'
                );
                $stmt->execute(['id' => $id]);
            }

            $stmt = $this->db->prepare('UPDATE pedidos SET estado = :estado WHERE id = :id');
            $stmt->execute(['estado' => $nuevo, 'id' => $id]);

            $this->db->commit();
            return null;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ===== dashboard del admin (se cuentan todos los pedidos menos los cancelados) =====

    // pedidos y ventas de hoy
    public function resumenHoy()
    {
        $fila = $this->db->query(
            "SELECT COUNT(*) AS pedidos, COALESCE(SUM(total), 0) AS ventas
             FROM pedidos
             WHERE DATE(creado_en) = CURDATE() AND estado <> 'Cancelado'"
        )->fetch();

        return ['pedidos' => (int) $fila['pedidos'], 'ventas' => (float) $fila['ventas']];
    }

    // ventas por día de los últimos $dias días (hoy incluido), con 0 en los días sin ventas
    // las fechas salen de MySQL para que "hoy" coincida con creado_en
    public function ventasUltimosDias($dias = 7)
    {
        $dias = max(1, (int) $dias);
        $hoy = $this->db->query('SELECT CURDATE()')->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT DATE(creado_en) AS dia, SUM(total) AS ventas
             FROM pedidos
             WHERE creado_en >= :desde AND estado <> 'Cancelado'
             GROUP BY DATE(creado_en)"
        );
        $desde = date('Y-m-d', strtotime($hoy . ' -' . ($dias - 1) . ' days'));
        $stmt->execute(['desde' => $desde]);

        $porDia = [];
        foreach ($stmt->fetchAll() as $fila) {
            $porDia[$fila['dia']] = (float) $fila['ventas'];
        }

        $serie = [];
        for ($i = $dias - 1; $i >= 0; $i--) {
            $fecha = date('Y-m-d', strtotime($hoy . ' -' . $i . ' days'));
            $serie[] = ['fecha' => $fecha, 'ventas' => $porDia[$fecha] ?? 0.0, 'hoy' => $fecha === $hoy];
        }

        return $serie;
    }

    // platos con más unidades vendidas
    public function masVendidos($limite = 5)
    {
        $stmt = $this->db->prepare(
            "SELECT pl.nombre, SUM(d.cantidad) AS unidades
             FROM pedido_detalle d
             JOIN pedidos p ON p.id = d.pedido_id
             JOIN platos pl ON pl.id = d.plato_id
             WHERE p.estado <> 'Cancelado'
             GROUP BY pl.id, pl.nombre
             ORDER BY unidades DESC, pl.nombre
             LIMIT :limite"
        );
        $stmt->bindValue('limite', (int) $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // últimos pedidos con el nombre del cliente y sus platos
    public function recientes($limite = 5)
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, u.nombre AS cliente
             FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id
             ORDER BY p.creado_en DESC, p.id DESC
             LIMIT :limite'
        );
        $stmt->bindValue('limite', (int) $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $this->adjuntarItems($stmt->fetchAll());
    }

    // añade a cada pedido su lista de platos
    private function adjuntarItems(array $pedidos)
    {
        if (empty($pedidos)) {
            return [];
        }

        $ids = array_column($pedidos, 'id');
        $marcas = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->db->prepare(
            "SELECT d.pedido_id, d.cantidad, d.precio_unitario, d.subtotal, pl.nombre
             FROM pedido_detalle d JOIN platos pl ON pl.id = d.plato_id
             WHERE d.pedido_id IN ($marcas)
             ORDER BY d.id"
        );
        $stmt->execute($ids);

        $items = [];
        foreach ($stmt->fetchAll() as $item) {
            $items[$item['pedido_id']][] = $item;
        }

        foreach ($pedidos as &$pedido) {
            $pedido['items'] = $items[$pedido['id']] ?? [];
        }
        unset($pedido);

        return $pedidos;
    }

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
