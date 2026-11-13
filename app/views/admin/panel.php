<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - <?= htmlspecialchars($seccion) ?></title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/admin.css') ?>">
</head>
<body>

    <div class="admin-layout">

        <?php include __DIR__ . '/_sidebar.php'; ?>

        <div class="panel-principal">

            <?php include __DIR__ . '/_topbar.php'; ?>

            <main class="contenido-dashboard">
                <div class="en-construccion">
                    <h1>EN CONSTRUCCIÓN</h1>
                </div>
            </main>

        </div>

    </div>

</body>
</html>
