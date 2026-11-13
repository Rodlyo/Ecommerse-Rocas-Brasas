<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Recuperar contraseña</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/auth.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/login.css') ?>">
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

                <div class="icono-wrap">
                    <div class="icono-caja">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 7a2 2 0 0 1 2 2m4 0a6 6 0 0 1-7.743 5.743L11 17H9v2H7v2H4a1 1 0 0 1-1-1v-2.586a1 1 0 0 1 .293-.707l5.964-5.964A6 6 0 0 1 21 9Z"></path>
                        </svg>
                    </div>
                </div>

                <div class="encabezado">
                    <h1>Recuperar Contraseña</h1>
                    <p>Confirma tu identidad para continuar</p>
                </div>

                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="correo@ejemplo.com">
                </div>

                <div class="campo">
                    <label for="dni">DNI registrado</label>
                    <input type="text" id="dni" name="dni" placeholder="8 dígitos" maxlength="8">
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono registrado</label>
                    <input type="text" id="telefono" name="telefono" placeholder="9 dígitos" maxlength="9">
                </div>

                <button type="button" class="btn-ingresar"><span>Verificar Datos</span></button>

                <div class="footer">
                    <a href="<?= BASE_URL ?>login">← Volver al inicio de sesión</a>
                </div>

            </div>
            </section>
        </div>

        <section class="imagen">
            <img src="<?= BASE_URL ?>public/img/restaurante-interior1.jpg" alt="Interior del restaurante Rocas Brasas">
        </section>

    </main>

</body>
</html>
