<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/home.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/footer.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-texto">
                <p class="eyebrow">LOS MEJORES POLLOS ESTAN AQUÍ</p>
                <h1>BIENVENIDO A ROCAS BRASAS, ES HORA DE PEDIR!</h1>
                <p class="hero-descripcion">Hacemos los mejores pollos de la Zona, a grandes precios para disfrutarlo junto a la familia!</p>
                <div class="hero-botones">
                    <a class="btn-principal" href="<?= BASE_URL ?>menu">Ver el Menú</a>
                </div>
            </div>

            <div class="hero-imagen">
                <img src="<?= BASE_URL ?>public/img/pollo-parrilla.jpg" alt="Pollo a la brasa Rocas Brasas">
            </div>
        </section>

        <section class="featurettes">
            <hr class="featurette-divisor featurette-divisor-inicio">

            <h2 class="featurettes-titulo">¿Por qué elegir Rocas Brasas?</h2>

            <div class="featurette">
                <div class="featurette-texto">
                    <h2>Fuego lento, sabor de siempre. <span>Así nace nuestro pollo.</span></h2>
                    <p>Cada pollo se marina durante horas con la receta de la casa y se asa al carbón, sin apuros, hasta quedar dorado por fuera y jugoso por dentro. Es el sabor que nos ha acompañado desde el primer día.</p>
                </div>
                <div class="featurette-cuadro"></div>
            </div>

            <hr class="featurette-divisor">

            <div class="featurette featurette-invertida">
                <div class="featurette-texto">
                    <h2>Hecho para compartir. <span>Como en casa.</span></h2>
                    <p>Papas fritas crocantes, ensalada fresca y nuestras cremas de la casa completan cada pedido. Un plato pensado para reunir a la familia y a los amigos alrededor de la mesa.</p>
                </div>
                <div class="featurette-cuadro"></div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

</body>
</html>
