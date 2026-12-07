<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Plato.php';
require_once __DIR__ . '/../models/Pedido.php';

class PedidosController extends Controller
{
    const DESTINOS_GESTION = [
        'gestion-pedidos', 'gestion-pedidos?ver=entregados', 'gestion-pedidos?ver=cancelados', 'gestion-pedidos?ver=todos',
        'admin/pedidos', 'admin/pedidos?ver=entregados', 'admin/pedidos?ver=cancelados', 'admin/pedidos?ver=todos',
    ];

    // mis pedidos
    public function index()
    {
        $logueado = !empty($_SESSION['usuario_id']);

        $this->render('usuario/pedidos', [
            'activo' => 'pedidos',
            'logueado' => $logueado,
            'pedidos' => $logueado ? (new Pedido())->listarPorUsuario($_SESSION['usuario_id']) : [],
            'aviso' => $this->tomarFlash(),
        ]);
    }

    // el cliente cancela su pedido pendiente
    public function cancelar()
    {
        $this->requerirLogin();
        $this->verificarCsrf();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $error = $id
            ? (new Pedido())->cambiarEstado($id, 'Cancelado', $_SESSION['usuario_id'])
            : 'El pedido no existe';

        $this->flash($error ? 'error' : 'exito', $error ?? 'Pedido #' . $id . ' cancelado');
        $this->redirigir('pedidos');
    }

    // cocina y admin cambian el estado
    public function estado()
    {
        $this->requerirLogin(['cocina', 'admin']);
        $this->verificarCsrf();

        $porDefecto = $_SESSION['usuario_rol'] === 'admin' ? 'admin/pedidos' : 'gestion-pedidos';
        $volver = $this->destinoSeguro($_POST['volver'] ?? '', self::DESTINOS_GESTION, $porDefecto);

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $nuevo = $_POST['estado'] ?? '';

        $error = ($id && array_key_exists($nuevo, Pedido::TRANSICIONES))
            ? (new Pedido())->cambiarEstado($id, $nuevo)
            : 'Solicitud no válida';

        $this->flash($error ? 'error' : 'exito', $error ?? 'Pedido #' . $id . ' → ' . $nuevo);
        $this->redirigir($volver);
    }

    // datos de la vista de gestión (los usan CocinaController y AdminController)
    public static function datosGestion($rutaBase)
    {
        $ver = $_GET['ver'] ?? 'activos';
        if (!array_key_exists($ver, Pedido::VISTAS)) {
            $ver = 'activos';
        }

        $aviso = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return [
            'pedidos' => (new Pedido())->listar(Pedido::VISTAS[$ver]),
            'ver' => $ver,
            'rutaBase' => $rutaBase,
            'volver' => $rutaBase . ($ver === 'activos' ? '' : '?ver=' . $ver),
            'aviso' => $aviso,
        ];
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
