<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Menú</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/carta.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/footer.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main>
        <div class="menu-encabezado">
            <h1>El Menú</h1>
            <p>Platos preparados al carbón con la receta de siempre, directo a tu mesa.</p>
        </div>

        <?php if (empty($platos)): ?>
            <p class="menu-vacio">Pronto tendremos nuestra carta disponible aquí.</p>
        <?php else: ?>
            <div class="menu-grid">
                <?php foreach ($platos as $plato): ?>
                    <article class="plato-card">
                        <?php if (!empty($plato['imagen'])): ?>
                            <img class="plato-card-imagen" src="<?= htmlspecialchars($plato['imagen']) ?>" alt="<?= htmlspecialchars($plato['nombre']) ?>">
                        <?php else: ?>
                            <div class="plato-card-imagen-vacia"></div>
                        <?php endif; ?>
                        <h2 class="plato-card-nombre"><?= htmlspecialchars($plato['nombre']) ?></h2>
                        <p class="plato-card-descripcion"><?= htmlspecialchars($plato['descripcion']) ?></p>
                        <p class="plato-card-precio">S/ <?= number_format((float) $plato['precio'], 2) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>
