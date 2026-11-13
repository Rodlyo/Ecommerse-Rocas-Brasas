<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Mis Pedidos</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/home.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main class="contenido">
        <?php if ($logueado): ?>
            <h1>EN CONSTRUCCIÓN</h1>
        <?php else: ?>
            <h1>Debes iniciar sesión</h1>
            <p>Inicia sesión para ver tus pedidos.</p>
            <a class="btn-principal" href="<?= BASE_URL ?>login">Iniciar sesión</a>
        <?php endif; ?>
    </main>

</body>
</html>
