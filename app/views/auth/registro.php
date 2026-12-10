<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Registro</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/auth.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/registro.css') ?>">
</head>
<body>

    <main class="auth-container">

        <div class="auth-col">
            <header class="navbar">
                <a class="navbar-logo" href="<?= BASE_URL ?>">
                    <span class="logo-nombre">Rocas Brasas</span>
                    <span class="logo-subtitulo">Pollos a la Brasa</span>
                </a>
            </header>

            <section class="auth-panel">
            <div class="contenido">

                <div class="logo">
                    <div class="logo-circulo">R</div>
                    <span>Rocas Brasas</span>
                </div>

                <div class="encabezado">
                    <h1>Regístrate</h1>
                    <p>Por favor, introduce tus datos para poder registrarte.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form class="formulario" method="POST" action="<?= BASE_URL ?>registro">

                    <div class="campo">
                        <label for="nombre">NOMBRE</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" maxlength="25" data-solo="letras" title="Solo letras y espacios (máximo 25)" required>
                    </div>

                    <div class="campo">
                        <label for="dni">DNI</label>
                        <input type="text" id="dni" name="dni" placeholder="8 dígitos" maxlength="8" pattern="\d{8}" inputmode="numeric" data-solo="numeros" title="8 dígitos" required>
                    </div>

                    <div class="campo">
                        <label for="telefono">TELÉFONO</label>
                        <input type="text" id="telefono" name="telefono" placeholder="9 dígitos" maxlength="9" pattern="\d{9}" inputmode="numeric" data-solo="numeros" title="9 dígitos" required>
                    </div>

                    <div class="campo">
                        <label for="email">CORREO ELECTRÓNICO</label>
                        <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" maxlength="25" required>
                    </div>

                    <div class="campo">
                        <label for="password">CONTRASEÑA</label>
                        <div class="input-password">
                            <input type="password" id="password" name="password" placeholder="Entre 8 y 25 caracteres" minlength="8" maxlength="25" required>
                            <button type="button" class="mostrar" data-target="password">◉</button>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="confirmar">CONFIRMAR CONTRASEÑA</label>
                        <div class="input-password">
                            <input type="password" id="confirmar" name="confirmar" placeholder="Repite tu contraseña" minlength="8" maxlength="25" required>
                            <button type="button" class="mostrar" data-target="confirmar">◉</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-registrar">Regístrame</button>

                </form>

                <a class="volver" href="<?= BASE_URL ?>login">¿Ya tienes cuenta? Inicia sesión</a>

            </div>
            </section>
        </div>

        <section class="imagen">
            <img src="<?= BASE_URL ?>public/img/pollo-parrilla.jpg" alt="Pollos a la brasa en la parrilla">
        </section>

    </main>

    <script src="<?= asset('public/js/login.js') ?>"></script>
    <script src="<?= asset('public/js/validaciones.js') ?>"></script>
</body>
</html>
