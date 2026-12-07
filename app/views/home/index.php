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

        <?php
        $banners = [
            ['public/img/carrusel1.png', 'Pollo a la brasa como en casa. Dorado a la leña, jugoso por dentro y crocante por fuera. Con papas, ensalada y cremas.'],
            ['public/img/carrusel2.png', 'Arma tu combo: 1/4 de pollo ideal para uno, 1/2 pollo para compartir de a dos o pollo entero, el favorito de la familia. Todos con papas fritas, ensalada y cremas de la casa.'],
            ['public/img/carrusel3.png', '¿Antojo de pollito? Pide ya. Recién salido de la brasa, delivery y para llevar.'],
        ];
        ?>
        <section class="carrusel" aria-roledescription="carrusel" aria-label="Promociones de Rocas Brasas" tabindex="0">
            <div class="carrusel-pista">
                <?php foreach ($banners as $i => [$imagen, $texto]): ?>
                    <div class="carrusel-slide" role="group" aria-roledescription="diapositiva" aria-label="<?= $i + 1 ?> de <?= count($banners) ?>"<?= $i > 0 ? ' aria-hidden="true"' : '' ?>>
                        <img src="<?= asset($imagen) ?>" alt="<?= htmlspecialchars($texto) ?>" width="1920" height="600">
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="button" class="carrusel-flecha carrusel-anterior" aria-label="Diapositiva anterior">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button type="button" class="carrusel-flecha carrusel-siguiente" aria-label="Diapositiva siguiente">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>

            <div class="carrusel-puntos">
                <?php foreach ($banners as $i => $banner): ?>
                    <button type="button" class="carrusel-punto" aria-label="Ir a la diapositiva <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="featurettes">
            <h2 class="featurettes-titulo">¿Por qué elegir Rocas Brasas?</h2>

            <div class="featurette">
                <div class="featurette-texto">
                    <h2>Fuego lento, sabor de siempre. <span>Así nace nuestro pollo.</span></h2>
                    <p>Cada pollo se marina durante horas con la receta de la casa y se asa al carbón, sin apuros, hasta quedar dorado por fuera y jugoso por dentro. Es el sabor que nos ha acompañado desde el primer día.</p>
                </div>
                <div class="featurette-cuadro"><img src="https://elcomercio.pe/resizer/v2/R775RCB5LFGT3OW66R756AWXKU.jpg?auth=46e6fd66e26de63e1c88187f0f86ac2f40f7b4616510deb7d0e36824ad297c96&amp;width=980&amp;height=656&amp;quality=75&amp;smart=true" alt="Pollo a la brasa asado al carbón" loading="lazy"></div>
            </div>

            <hr class="featurette-divisor">

            <div class="featurette featurette-invertida">
                <div class="featurette-texto">
                    <h2>Hecho para compartir. <span>Como en casa.</span></h2>
                    <p>Papas fritas crocantes, ensalada fresca y nuestras cremas de la casa completan cada pedido. Un plato pensado para reunir a la familia y a los amigos alrededor de la mesa.</p>
                </div>
                <div class="featurette-cuadro"><img src="https://lacamara.pe/wp-content/uploads/2023/09/MicrosoftTeams-image-32.jpg" alt="Pollo a la brasa con papas y ensalada para compartir" loading="lazy"></div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <script src="<?= asset('public/js/carrusel.js') ?>"></script>
</body>
</html>
