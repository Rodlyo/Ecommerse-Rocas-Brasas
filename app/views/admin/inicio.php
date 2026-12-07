<?php
$e = function ($valor) {
    return htmlspecialchars((string) $valor);
};
$diasCortos = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
$claseEstado = [
    'Pendiente' => 'estado-pendiente',
    'Preparando' => 'estado-cocina',
    'Listo' => 'estado-listo',
    'Entregado' => 'estado-entregado',
    'Cancelado' => 'estado-cancelado',
];
$maxVentas = max(array_column($ventasSemana, 'ventas') ?: [0]);
$maxUnidades = $masVendidos ? (int) $masVendidos[0]['unidades'] : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Inicio</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/admin.css') ?>">
</head>
<body>

    <div class="admin-layout">

        <?php include __DIR__ . '/_sidebar.php'; ?>

        <div class="panel-principal">

            <?php include __DIR__ . '/_topbar.php'; ?>

            <main class="contenido-dashboard contenido-inicio">

                <div class="bienvenida">
                    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Administrador') ?></h1>
                    <p>Administrador Rocas Brasas</p>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Ventas de hoy</p>
                            <p class="stat-valor">S/ <?= number_format($resumen['ventas'], 2) ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 2-1.58l1.65-7.39H5.12"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Pedidos de hoy</p>
                            <p class="stat-valor"><?= (int) $resumen['pedidos'] ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Usuarios registrados</p>
                            <p class="stat-valor"><?= (int) $usuarios ?></p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Platos activos</p>
                            <p class="stat-valor"><?= (int) $platosActivos ?></p>
                        </div>
                    </div>
                </div>

                <div class="charts-grid">

                    <div class="chart-card">
                        <h2>Ventas de los últimos 7 días (S/)</h2>
                        <div class="bar-chart">
                            <?php foreach ($ventasSemana as $dia): ?>
                                <?php $altura = $maxVentas > 0 ? round($dia['ventas'] / $maxVentas * 100) : 0; ?>
                                <div class="bar-col" title="<?= date('d/m', strtotime($dia['fecha'])) ?>: S/ <?= number_format($dia['ventas'], 2) ?>">
                                    <span class="bar-valor"><?= number_format($dia['ventas'], 0) ?></span>
                                    <div class="bar<?= $dia['hoy'] ? ' bar-hoy' : '' ?>" style="height: <?= $altura ?>%;"></div>
                                    <span class="bar-label"><?= $dia['hoy'] ? 'Hoy' : $diasCortos[(int) date('w', strtotime($dia['fecha']))] ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="chart-card">
                        <h2>Platos más vendidos</h2>
                        <?php if (empty($masVendidos)): ?>
                            <p class="dashboard-vacio">Aún no hay ventas registradas.</p>
                        <?php else: ?>
                            <ul class="top-platos">
                                <?php foreach ($masVendidos as $plato): ?>
                                    <?php $ancho = $maxUnidades > 0 ? round($plato['unidades'] / $maxUnidades * 100) : 0; ?>
                                    <li class="plato-row">
                                        <span class="plato-nombre"><?= $e($plato['nombre']) ?></span>
                                        <span class="plato-barra-wrap"><span class="plato-barra" style="width: <?= $ancho ?>%;"></span></span>
                                        <span class="plato-numero"><?= (int) $plato['unidades'] ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="chart-card pedidos-recientes">
                    <div class="chart-cabecera">
                        <h2>Pedidos recientes</h2>
                        <a class="chart-enlace" href="<?= BASE_URL ?>admin/pedidos">Ver todos</a>
                    </div>
                    <?php if (empty($recientes)): ?>
                        <p class="dashboard-vacio">Aún no hay pedidos.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Plato principal</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recientes as $pedido): ?>
                                    <?php
                                    $items = $pedido['items'];
                                    $principal = $items ? $items[0]['nombre'] : '—';
                                    $extra = count($items) > 1 ? ' y ' . (count($items) - 1) . ' más' : '';
                                    ?>
                                    <tr>
                                        <td>#<?= (int) $pedido['id'] ?></td>
                                        <td><?= $e($pedido['cliente']) ?></td>
                                        <td><?= $e($principal . $extra) ?></td>
                                        <td>S/ <?= number_format((float) $pedido['total'], 2) ?></td>
                                        <td><span class="estado <?= $claseEstado[$pedido['estado']] ?? 'estado-entregado' ?>"><?= $e($pedido['estado']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

            </main>

        </div>

    </div>

</body>
</html>
