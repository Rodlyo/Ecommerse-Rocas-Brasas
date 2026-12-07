<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($ver === 'activos'): ?>
        <meta http-equiv="refresh" content="30">
    <?php endif; ?>
    <title>Rocas Brasas - Pedidos</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/admin.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/menu.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/pedidos.css') ?>">
</head>
<body>

    <div class="admin-layout">

        <?php include __DIR__ . '/_sidebar.php'; ?>

        <div class="panel-principal">

            <?php include __DIR__ . '/_topbar.php'; ?>

            <main class="contenido-dashboard contenido-inicio">
                <?php include __DIR__ . '/../partials/gestion_pedidos.php'; ?>
            </main>

        </div>

    </div>

</body>
</html>
