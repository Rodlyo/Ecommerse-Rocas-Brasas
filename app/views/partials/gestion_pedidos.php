<?php
$e = function ($valor) {
    return htmlspecialchars((string) $valor);
};
$pestanas = [
    'activos' => 'En curso',
    'entregados' => 'Entregados',
    'cancelados' => 'Cancelados',
    'todos' => 'Todos',
];
// siguiente paso de cada estado (botón principal)
$siguiente = [
    'Pendiente' => ['Preparando', 'Empezar a preparar'],
    'Preparando' => ['Listo', 'Marcar listo'],
    'Listo' => ['Entregado', 'Entregado al cliente'],
];
$fecha = function ($valor) {
    $marca = strtotime($valor);
    return date('Y-m-d', $marca) === date('Y-m-d') ? date('H:i', $marca) : date('d/m H:i', $marca);
};
?>
                <div class="seccion-titulo">
                    <h1>Pedidos</h1>
                    <p>Pedidos para recojo en tienda. Avanza cada pedido según su preparación.</p>
                </div>

                <?php if ($aviso): ?>
                    <div class="aviso aviso-<?= $e($aviso['tipo']) ?>" role="status"><?= $e($aviso['mensaje']) ?></div>
                <?php endif; ?>

                <nav class="pedidos-pestanas" aria-label="Filtrar pedidos">
                    <?php foreach ($pestanas as $clave => $texto): ?>
                        <a href="<?= BASE_URL . $rutaBase . ($clave === 'activos' ? '' : '?ver=' . $clave) ?>"
                           class="<?= $ver === $clave ? 'activa' : '' ?>"
                           <?= $ver === $clave ? 'aria-current="page"' : '' ?>><?= $texto ?></a>
                    <?php endforeach; ?>
                    <?php if ($ver === 'activos'): ?>
                        <span class="pedidos-refresco">Se actualiza cada 30 s</span>
                    <?php endif; ?>
                </nav>

                <div class="tabla-contenedor">
                    <table class="tabla-crud tabla-pedidos">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Hora</th>
                                <th>Cliente</th>
                                <th>Recojo</th>
                                <th>Platos</th>
                                <th>Total</th>
                                <th>Pago</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pedidos)): ?>
                                <tr>
                                    <td colspan="9" class="tabla-vacia">No hay pedidos en esta lista.</td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($pedidos as $pedido): ?>
                                <tr>
                                    <td><strong><?= (int) $pedido['id'] ?></strong></td>
                                    <td><?= $fecha($pedido['creado_en']) ?></td>
                                    <td>
                                        <?= $e($pedido['cliente']) ?>
                                        <span class="pedido-dato"><?= $e($pedido['telefono']) ?></span>
                                    </td>
                                    <td><?= $e($pedido['hora_recojo']) ?></td>
                                    <td>
                                        <ul class="pedido-items">
                                            <?php foreach ($pedido['items'] as $item): ?>
                                                <li><strong><?= (int) $item['cantidad'] ?>×</strong> <?= $e($item['nombre']) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </td>
                                    <td><strong>S/ <?= number_format((float) $pedido['total'], 2) ?></strong></td>
                                    <td>
                                        <?= $e($pedido['metodo_pago']) ?>
                                        <span class="pedido-dato"><?= $e($pedido['comprobante']) ?></span>
                                    </td>
                                    <td><span class="estado-badge estado-<?= strtolower($e($pedido['estado'])) ?>"><?= $e($pedido['estado']) ?></span></td>
                                    <td>
                                        <div class="pedido-acciones">
                                            <?php if (isset($siguiente[$pedido['estado']])): ?>
                                                <form class="form-inline" method="post" action="<?= BASE_URL ?>pedidos/estado">
                                                    <?= csrf_campo() ?>
                                                    <input type="hidden" name="volver" value="<?= $e($volver) ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $pedido['id'] ?>">
                                                    <input type="hidden" name="estado" value="<?= $siguiente[$pedido['estado']][0] ?>">
                                                    <button type="submit" class="btn-pedido btn-pedido-avanzar"><?= $siguiente[$pedido['estado']][1] ?></button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if (in_array('Cancelado', \Pedido::TRANSICIONES[$pedido['estado']] ?? [], true)): ?>
                                                <form class="form-inline" method="post" action="<?= BASE_URL ?>pedidos/estado" onsubmit="return confirm('¿Cancelar el pedido #<?= (int) $pedido['id'] ?>? Se devolverá el stock.');">
                                                    <?= csrf_campo() ?>
                                                    <input type="hidden" name="volver" value="<?= $e($volver) ?>">
                                                    <input type="hidden" name="id" value="<?= (int) $pedido['id'] ?>">
                                                    <input type="hidden" name="estado" value="Cancelado">
                                                    <button type="submit" class="btn-pedido btn-pedido-cancelar">Cancelar</button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if (!isset($siguiente[$pedido['estado']])): ?>
                                                <span class="pedido-dato">—</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
