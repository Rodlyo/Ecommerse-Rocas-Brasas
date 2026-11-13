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
                            <p class="stat-valor">S/ 1,245.00</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"></circle><circle cx="19" cy="21" r="1"></circle><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 2-1.58l1.65-7.39H5.12"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Pedidos de hoy</p>
                            <p class="stat-valor">86</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Usuarios registrados</p>
                            <p class="stat-valor">342</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icono">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                        </div>
                        <div>
                            <p class="stat-label">Platos activos</p>
                            <p class="stat-valor">42</p>
                        </div>
                    </div>
                </div>

                <div class="charts-grid">

                    <div class="chart-card">
                        <h2>Ventas de la semana (S/)</h2>
                        <div class="bar-chart">
                            <div class="bar-col">
                                <span class="bar-valor">420</span>
                                <div class="bar" style="height: 51%;"></div>
                                <span class="bar-label">Lun</span>
                            </div>
                            <div class="bar-col">
                                <span class="bar-valor">380</span>
                                <div class="bar" style="height: 46%;"></div>
                                <span class="bar-label">Mar</span>
                            </div>
                            <div class="bar-col">
                                <span class="bar-valor">510</span>
                                <div class="bar" style="height: 62%;"></div>
                                <span class="bar-label">Mié</span>
                            </div>
                            <div class="bar-col">
                                <span class="bar-valor">460</span>
                                <div class="bar" style="height: 56%;"></div>
                                <span class="bar-label">Jue</span>
                            </div>
                            <div class="bar-col">
                                <span class="bar-valor">690</span>
                                <div class="bar" style="height: 84%;"></div>
                                <span class="bar-label">Vie</span>
                            </div>
                            <div class="bar-col">
                                <span class="bar-valor">820</span>
                                <div class="bar" style="height: 100%;"></div>
                                <span class="bar-label">Sáb</span>
                            </div>
                            <div class="bar-col">
                                <span class="bar-valor">350</span>
                                <div class="bar" style="height: 43%;"></div>
                                <span class="bar-label">Dom</span>
                            </div>
                        </div>
                    </div>

                    <div class="chart-card">
                        <h2>Platos más vendidos</h2>
                        <ul class="top-platos">
                            <li class="plato-row">
                                <span class="plato-nombre">1/4 Pollo con Papas</span>
                                <span class="plato-barra-wrap"><span class="plato-barra" style="width: 100%;"></span></span>
                                <span class="plato-numero">410</span>
                            </li>
                            <li class="plato-row">
                                <span class="plato-nombre">Pollo a la Brasa Entero</span>
                                <span class="plato-barra-wrap"><span class="plato-barra" style="width: 78%;"></span></span>
                                <span class="plato-numero">320</span>
                            </li>
                            <li class="plato-row">
                                <span class="plato-nombre">1/2 Pollo con Ensalada</span>
                                <span class="plato-barra-wrap"><span class="plato-barra" style="width: 59%;"></span></span>
                                <span class="plato-numero">240</span>
                            </li>
                            <li class="plato-row">
                                <span class="plato-nombre">Pollo Broaster</span>
                                <span class="plato-barra-wrap"><span class="plato-barra" style="width: 44%;"></span></span>
                                <span class="plato-numero">180</span>
                            </li>
                            <li class="plato-row">
                                <span class="plato-nombre">Anticuchos de Corazón</span>
                                <span class="plato-barra-wrap"><span class="plato-barra" style="width: 37%;"></span></span>
                                <span class="plato-numero">150</span>
                            </li>
                        </ul>
                    </div>

                </div>

                <div class="chart-card pedidos-recientes">
                    <h2>Pedidos recientes</h2>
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
                            <tr>
                                <td>#1042</td>
                                <td>Carlos Mendoza</td>
                                <td>1/4 Pollo con Papas</td>
                                <td>S/ 25.00</td>
                                <td><span class="estado estado-listo">Listo</span></td>
                            </tr>
                            <tr>
                                <td>#1041</td>
                                <td>Lucía Ramos</td>
                                <td>Pollo a la Brasa Entero</td>
                                <td>S/ 35.00</td>
                                <td><span class="estado estado-cocina">En cocina</span></td>
                            </tr>
                            <tr>
                                <td>#1040</td>
                                <td>Jorge Quispe</td>
                                <td>1/2 Pollo con Ensalada</td>
                                <td>S/ 35.00</td>
                                <td><span class="estado estado-entregado">Entregado</span></td>
                            </tr>
                            <tr>
                                <td>#1039</td>
                                <td>Ana Torres</td>
                                <td>Anticuchos de Corazón</td>
                                <td>S/ 18.00</td>
                                <td><span class="estado estado-cocina">En cocina</span></td>
                            </tr>
                            <tr>
                                <td>#1038</td>
                                <td>Miguel Flores</td>
                                <td>Pollo Broaster</td>
                                <td>S/ 28.00</td>
                                <td><span class="estado estado-entregado">Entregado</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>


            </main>

        </div>

    </div>

</body>
</html>
