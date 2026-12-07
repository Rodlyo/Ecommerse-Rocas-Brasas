<?php
$e = function ($valor) {
    return htmlspecialchars((string) $valor);
};
$metodosPagoTexto = [
    'Tarjeta' => 'Tarjeta en caja',
    'Yape/Plin' => 'Yape / Plin',
    'Efectivo' => 'Efectivo en caja',
];
$descripcionEstado = [
    'Pendiente' => 'Recibimos tu pedido. Pronto empezaremos a prepararlo.',
    'Preparando' => 'Tu pedido se está preparando en cocina.',
    'Listo' => '¡Tu pedido está listo! Puedes recogerlo en el local.',
    'Entregado' => 'Pedido entregado. ¡Buen provecho!',
    'Cancelado' => 'Este pedido fue cancelado.',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Mis Pedidos</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/home.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/pedidos.css') ?>">
    <?php if ($logueado): ?>
        <link rel="stylesheet" href="<?= asset('public/css/footer.css') ?>">
    <?php endif; ?>
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <?php if ($logueado): ?>
        <main class="mis-pedidos">
            <div class="mis-pedidos-encabezado">
                <h1>Mis Pedidos</h1>
                <p>Revisa el estado de tus pedidos para recoger en tienda.</p>
            </div>

            <?php if ($aviso): ?>
                <div class="mis-pedidos-aviso mis-pedidos-aviso-<?= $e($aviso['tipo']) ?>" role="status"><?= $e($aviso['mensaje']) ?></div>
            <?php endif; ?>

            <?php if (empty($pedidos)): ?>
                <div class="mis-pedidos-vacio">
                    <p>Aún no tienes pedidos.</p>
                    <a class="btn-principal" href="<?= BASE_URL ?>menu">Ver el menú</a>
                </div>
            <?php else: ?>
                <div class="mis-pedidos-lista">
                    <?php foreach ($pedidos as $pedido): ?>
                        <article class="pedido-card">
                            <header class="pedido-card-cabecera">
                                <div>
                                    <h2>Pedido #<?= (int) $pedido['id'] ?></h2>
                                    <span class="pedido-dato"><?= date('d/m/Y H:i', strtotime($pedido['creado_en'])) ?></span>
                                </div>
                                <span class="estado-badge estado-<?= strtolower($e($pedido['estado'])) ?>"><?= $e($pedido['estado']) ?></span>
                            </header>

                            <p class="pedido-card-estado"><?= $e($descripcionEstado[$pedido['estado']] ?? '') ?></p>

                            <ul class="pedido-card-items">
                                <?php foreach ($pedido['items'] as $item): ?>
                                    <li>
                                        <span><?= (int) $item['cantidad'] ?>× <?= $e($item['nombre']) ?></span>
                                        <span>S/ <?= number_format((float) $item['subtotal'], 2) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <dl class="pedido-card-datos">
                                <div><dt>Recojo</dt><dd><?= $e($pedido['hora_recojo']) ?></dd></div>
                                <div><dt>Pago</dt><dd><?= $e($metodosPagoTexto[$pedido['metodo_pago']] ?? $pedido['metodo_pago']) ?> · <?= $e($pedido['comprobante']) ?></dd></div>
                                <div class="pedido-card-total"><dt>Total</dt><dd>S/ <?= number_format((float) $pedido['total'], 2) ?></dd></div>
                            </dl>

                            <?php if ($pedido['estado'] === 'Pendiente'): ?>
                                <form method="post" action="<?= BASE_URL ?>pedidos/cancelar" onsubmit="return confirm('¿Cancelar el pedido #<?= (int) $pedido['id'] ?>?');">
                                    <?= csrf_campo() ?>
                                    <input type="hidden" name="id" value="<?= (int) $pedido['id'] ?>">
                                    <button type="submit" class="pedido-card-cancelar">Cancelar pedido</button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <?php include __DIR__ . '/../partials/footer.php'; ?>
    <?php else: ?>
        <main class="contenido">
            <h1>Debes iniciar sesión</h1>
            <p>Inicia sesión para ver tus pedidos.</p>
            <a class="btn-principal" href="<?= BASE_URL ?>login">Iniciar sesión</a>
        </main>
    <?php endif; ?>

</body>
</html>
