<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Gestión de Usuarios</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/admin.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/menu.css') ?>">
</head>
<body>

    <div class="admin-layout">

        <?php include __DIR__ . '/_sidebar.php'; ?>

        <div class="panel-principal">

            <?php include __DIR__ . '/_topbar.php'; ?>

            <main class="contenido-dashboard contenido-inicio">
                <?php include __DIR__ . '/../partials/crud_usuarios.php'; ?>
            </main>

        </div>

    </div>

    <script src="<?= asset('public/js/validaciones.js') ?>"></script>
</body>
</html>
