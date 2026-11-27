<?php
$metodosPagoTexto = [
    'Tarjeta' => 'Tarjeta en caja',
    'Yape/Plin' => 'Yape / Plin (QR)',
    'Efectivo' => 'Efectivo en caja',
];
$categoriasPresentes = array_unique(array_column($platos, 'categoria'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Menú</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/carta.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/carrito.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/footer.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main data-base-url="<?= htmlspecialchars(BASE_URL) ?>">
        <div class="menu-encabezado">
            <h1>El Menú</h1>
            <p>Platos preparados al carbón con la receta de siempre, directo a tu mesa.</p>
        </div>

        <?php if (empty($platos)): ?>
            <p class="menu-vacio">Pronto tendremos nuestra carta disponible aquí.</p>
        <?php else: ?>
            <div class="menu-filtros" role="toolbar" aria-label="Filtrar por categoría">
                <button type="button" class="filtro-chip activo" data-filtro="todos" aria-pressed="true">Todos</button>
                <?php foreach ($categorias as $clave => $texto): ?>
                    <?php if (in_array($clave, $categoriasPresentes, true)): ?>
                        <button type="button" class="filtro-chip" data-filtro="<?= $clave ?>" aria-pressed="false"><?= $texto ?></button>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="menu-grid">
                <?php foreach ($platos as $plato): ?>
                    <?php $stock = (int) $plato['stock']; ?>
                    <article class="plato-card"
                             data-id="<?= (int) $plato['id'] ?>"
                             data-nombre="<?= htmlspecialchars($plato['nombre']) ?>"
                             data-precio="<?= number_format((float) $plato['precio'], 2, '.', '') ?>"
                             data-imagen="<?= htmlspecialchars($plato['imagen'] ?? '') ?>"
                             data-stock="<?= $stock ?>"
                             data-categoria="<?= htmlspecialchars($plato['categoria']) ?>">
                        <?php if (!empty($plato['imagen'])): ?>
                            <img class="plato-card-imagen" src="<?= htmlspecialchars($plato['imagen']) ?>" alt="<?= htmlspecialchars($plato['nombre']) ?>">
                        <?php else: ?>
                            <div class="plato-card-imagen-vacia"></div>
                        <?php endif; ?>
                        <span class="plato-card-categoria"><?= htmlspecialchars($categorias[$plato['categoria']] ?? $plato['categoria']) ?></span>
                        <h2 class="plato-card-nombre"><?= htmlspecialchars($plato['nombre']) ?></h2>
                        <p class="plato-card-descripcion"><?= htmlspecialchars($plato['descripcion']) ?></p>
                        <p class="plato-card-precio">S/ <?= number_format((float) $plato['precio'], 2) ?></p>
                        <?php if ($stock > 0): ?>
                            <button type="button" class="btn-anadir" data-anadir>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                                Añadir al pedido
                            </button>
                        <?php else: ?>
                            <button type="button" class="btn-anadir" disabled>Agotado</button>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <?php if (!empty($platos)): ?>
        <!-- botón flotante -->
        <button type="button" class="carrito-flotante" id="carrito-abrir" aria-controls="carrito-panel" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
            <span>Mi pedido</span>
            <span class="carrito-contador" id="carrito-contador">0</span>
        </button>

        <!-- panel del carrito -->
        <div class="carrito-overlay" id="carrito-overlay"></div>
        <aside class="carrito-panel" id="carrito-panel" aria-labelledby="carrito-titulo" aria-hidden="true">
            <div class="carrito-cabecera">
                <div>
                    <h2 id="carrito-titulo">Pedido para recojo</h2>
                    <span class="carrito-etiqueta">Recoger en local</span>
                </div>
                <button type="button" class="carrito-cerrar" id="carrito-cerrar" aria-label="Cerrar pedido">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            <div class="carrito-cuerpo">
                <ul class="carrito-items" id="carrito-items"></ul>
                <div class="carrito-vacio" id="carrito-vacio">
                    <p>Tu pedido está vacío</p>
                    <span>Añade platos de la carta para recogerlos en el local.</span>
                </div>
            </div>

            <div class="carrito-pie">
                <dl class="carrito-resumen">
                    <div><dt>Op. gravada</dt><dd id="carrito-base">S/ 0.00</dd></div>
                    <div><dt>IGV (18%)</dt><dd id="carrito-igv">S/ 0.00</dd></div>
                    <div class="carrito-total"><dt>Total a pagar</dt><dd id="carrito-total">S/ 0.00</dd></div>
                </dl>
                <button type="button" class="btn-carrito-principal" id="carrito-pedir">Pedir y recoger en tienda</button>
                <button type="button" class="btn-carrito-secundario" id="carrito-vaciar">Vaciar pedido</button>
                <p class="carrito-nota">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    Listo para recoger en 20–30 min aproximadamente
                </p>
            </div>
        </aside>

        <!-- checkout -->
        <div class="checkout-modal" id="checkout-modal" role="dialog" aria-modal="true" aria-labelledby="checkout-titulo" aria-hidden="true">
            <div class="checkout-caja">
                <h2 id="checkout-titulo">Datos para recojo</h2>
                <p class="checkout-subtitulo">Tu pedido se preparará para entregarse en barra.</p>

                <?php if ($cliente): ?>
                    <form id="checkout-form" class="checkout-form">
                        <div class="checkout-fila">
                            <label>Recoge
                                <input type="text" value="<?= htmlspecialchars($cliente['nombre']) ?>" readonly>
                            </label>
                            <label>Teléfono
                                <input type="text" value="<?= htmlspecialchars($cliente['telefono']) ?>" readonly>
                            </label>
                        </div>

                        <label>Hora estimada de recojo
                            <select name="hora_recojo" required>
                                <?php foreach ($horasRecojo as $hora): ?>
                                    <option value="<?= htmlspecialchars($hora) ?>"><?= htmlspecialchars($hora) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                        <div class="checkout-fila">
                            <label>Comprobante
                                <select name="comprobante" required>
                                    <?php foreach ($comprobantes as $comprobante): ?>
                                        <option value="<?= $comprobante ?>"><?= $comprobante ?> de venta</option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>Forma de pago
                                <select name="metodo_pago" id="checkout-metodo" required>
                                    <?php foreach ($metodosPago as $metodo): ?>
                                        <option value="<?= htmlspecialchars($metodo) ?>"><?= $metodosPagoTexto[$metodo] ?? htmlspecialchars($metodo) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>

                        <div class="checkout-qr" id="checkout-qr" hidden>
                            <div class="checkout-qr-imagen">
                                <img src="<?= asset('public/img/qr-demo.svg') ?>" alt="Código QR de demostración para pagar con Yape o Plin" width="160" height="160">
                                <span class="checkout-qr-demo">DEMO</span>
                            </div>
                            <p class="checkout-qr-destino">Rocas Brasas · 999 999 999</p>
                            <p class="checkout-qr-monto">Paga <strong id="checkout-qr-monto">S/ 0.00</strong></p>
                            <p class="checkout-qr-nota">Pago simulado de demostración. Muestra la captura de tu pago en caja al recoger.</p>
                        </div>

                        <div class="checkout-resumen">
                            <p class="checkout-resumen-titulo">Resumen del pedido</p>
                            <ul id="checkout-items"></ul>
                            <div class="checkout-resumen-total">
                                <span id="checkout-total-texto">Total a pagar en caja</span>
                                <span id="checkout-total">S/ 0.00</span>
                            </div>
                        </div>

                        <div class="checkout-botones">
                            <button type="button" class="btn-carrito-secundario" data-cerrar-checkout>Cancelar</button>
                            <button type="submit" class="btn-carrito-principal" id="checkout-confirmar">Confirmar pedido</button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="checkout-login">
                        <p>Inicia sesión para confirmar tu pedido. Tu carrito se mantendrá guardado.</p>
                        <div class="checkout-botones">
                            <button type="button" class="btn-carrito-secundario" data-cerrar-checkout>Seguir viendo</button>
                            <a class="btn-carrito-principal" href="<?= BASE_URL ?>login">Iniciar sesión</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="toast" id="toast" role="status" aria-live="polite"></div>

        <script src="<?= asset('public/js/carrito.js') ?>"></script>
    <?php endif; ?>

</body>
</html>
