<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Plato.php';
require_once __DIR__ . '/../models/Pedido.php';

class PedidosController extends Controller
{
    // pedidos
    public function index()
    {
        $this->render('usuario/pedidos', [
            'activo' => 'pedidos',
            'logueado' => !empty($_SESSION['usuario_id']),
        ]);
    }

    // crear pedido desde el carrito (JSON)
    public function crear()
    {
        if (empty($_SESSION['usuario_id'])) {
            $this->responderJson(401, ['ok' => false, 'login' => true, 'mensaje' => 'Inicia sesión para confirmar tu pedido.']);
        }

        $entrada = json_decode(file_get_contents('php://input'), true);
        if (!is_array($entrada)) {
            $this->responderJson(400, ['ok' => false, 'mensaje' => 'Solicitud no válida.']);
        }

        $datos = [
            'hora_recojo' => $entrada['hora_recojo'] ?? '',
            'comprobante' => $entrada['comprobante'] ?? '',
            'metodo_pago' => $entrada['metodo_pago'] ?? '',
        ];

        if (
            !in_array($datos['hora_recojo'], Pedido::HORAS_RECOJO, true) ||
            !in_array($datos['comprobante'], Pedido::COMPROBANTES, true) ||
            !in_array($datos['metodo_pago'], Pedido::METODOS_PAGO, true)
        ) {
            $this->responderJson(422, ['ok' => false, 'mensaje' => 'Revisa los datos de recojo y pago.']);
        }

        // agrupar cantidades por plato
        $cantidades = [];
        foreach ((array) ($entrada['items'] ?? []) as $item) {
            $id = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
            $cantidad = filter_var($item['cantidad'] ?? null, FILTER_VALIDATE_INT);

            if ($id === false || $cantidad === false || $cantidad < 1) {
                $this->responderJson(422, ['ok' => false, 'mensaje' => 'El carrito contiene datos no válidos.']);
            }

            $cantidades[$id] = ($cantidades[$id] ?? 0) + $cantidad;
        }

        if (empty($cantidades)) {
            $this->responderJson(422, ['ok' => false, 'mensaje' => 'Tu carrito está vacío.']);
        }

        // precios siempre desde la BD
        $platos = (new Plato())->buscarActivosPorIds(array_keys($cantidades));
        $items = [];

        foreach ($cantidades as $id => $cantidad) {
            if (!isset($platos[$id])) {
                $this->responderJson(422, ['ok' => false, 'mensaje' => 'Uno de los platos ya no está disponible. Actualiza la página.']);
            }

            if ($cantidad > 20) {
                $this->responderJson(422, ['ok' => false, 'mensaje' => 'Máximo 20 unidades por plato.']);
            }

            $items[] = [
                'plato_id' => $id,
                'nombre' => $platos[$id]['nombre'],
                'cantidad' => $cantidad,
                'precio' => (float) $platos[$id]['precio'],
            ];
        }

        try {
            $pedido = (new Pedido())->crear($_SESSION['usuario_id'], $datos, $items);
        } catch (PDOException $e) {
            $this->responderJson(500, ['ok' => false, 'mensaje' => 'No se pudo registrar el pedido. Inténtalo de nuevo.']);
        } catch (RuntimeException $e) {
            // stock insuficiente
            $this->responderJson(409, ['ok' => false, 'mensaje' => $e->getMessage()]);
        } catch (Throwable $e) {
            $this->responderJson(500, ['ok' => false, 'mensaje' => 'No se pudo registrar el pedido. Inténtalo de nuevo.']);
        }

        $this->responderJson(200, ['ok' => true, 'pedido_id' => $pedido['id'], 'total' => $pedido['total']]);
    }

    // json
    private function responderJson($codigo, $datos)
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos);
        exit;
    }
}
