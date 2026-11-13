<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Iniciar sesión</title>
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
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </div>
                </div>

                <div class="encabezado">
                    <h1>Iniciar Sesión</h1>
                    <p>Ingresa tus credenciales para acceder a la plataforma</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>login">

                    <div class="campo">
                        <label for="email">Correo Electrónico</label>
                        <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
                    </div>

                    <div class="campo">
                        <div class="campo-cabecera">
                            <label for="password">Contraseña</label>
                            <a href="<?= BASE_URL ?>recuperar" class="olvidaste">¿Olvidaste tu contraseña?</a>
                        </div>
                        <div class="input-password">
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <button type="button" class="mostrar" data-target="password">
                                <svg class="icono-ojo-abierto" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg class="icono-ojo-cerrado" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.8 21.8 0 0 1 5.06-6.06"></path>
                                    <path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.8 21.8 0 0 1-3.22 4.44"></path>
                                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"></path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="recordar">
                        <input type="checkbox" id="recordar" name="recordar">
                        <label for="recordar">Recordar este dispositivo</label>
                    </div>

                    <button type="submit" class="btn-ingresar">
                        <span>Ingresar</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>

                </form>

                <div class="footer">
                    <p>¿No tienes una cuenta?<a href="<?= BASE_URL ?>registro">Regístrate aquí</a></p>
                </div>

            </div>
            </section>
        </div>

        <section class="imagen">
            <img src="<?= BASE_URL ?>public/img/restaurante-interior1.jpg" alt="Interior del restaurante Rocas Brasas">
        </section>

    </main>

    <script src="<?= asset('public/js/login.js') ?>"></script>
</body>
</html>
