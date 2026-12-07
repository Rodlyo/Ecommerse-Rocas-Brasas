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
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/menu.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/pedidos.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main class="contenido-crud">
        <?php include __DIR__ . '/../partials/gestion_pedidos.php'; ?>
    </main>

</body>
</html>
