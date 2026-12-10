<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Editar Perfil</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/login.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/perfil.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main class="perfil-wrap">
        <div class="contenido">

            <div class="icono-wrap">
                <div class="icono-caja">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7Z"></path>
                    </svg>
                </div>
            </div>

            <div class="encabezado">
                <h1>Editar Perfil</h1>
                <p>Actualiza tu información personal de cuenta</p>
            </div>

            <?php if ($actualizado): ?>
                <div class="exito">Perfil actualizado correctamente.</div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="error"><div><?= htmlspecialchars($error) ?></div></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>perfil">

                <div class="campo">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" maxlength="25" data-solo="letras" title="Solo letras y espacios (máximo 25)" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
                </div>

                <div class="campo">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" maxlength="8" pattern="\d{8}" inputmode="numeric" data-solo="numeros" title="8 dígitos" value="<?= htmlspecialchars($usuario['dni']) ?>" required>
                </div>

                <div class="campo">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="9" pattern="\d{9}" inputmode="numeric" data-solo="numeros" title="9 dígitos" value="<?= htmlspecialchars($usuario['telefono']) ?>" required>
                </div>

                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" maxlength="25" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                </div>

                <p class="divisor">Cambiar contraseña (opcional)</p>

                <div class="campo">
                    <label for="password">Nueva contraseña</label>
                    <div class="input-password">
                        <input type="password" id="password" name="password" placeholder="Entre 8 y 25 caracteres" minlength="8" maxlength="25">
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

                <div class="campo">
                    <label for="confirmar">Confirmar nueva contraseña</label>
                    <div class="input-password">
                        <input type="password" id="confirmar" name="confirmar" placeholder="Repite la contraseña" minlength="8" maxlength="25">
                        <button type="button" class="mostrar" data-target="confirmar">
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

                <div class="acciones">
                    <a class="btn-secundario" href="<?= BASE_URL ?>logout">Cerrar sesión</a>
                    <button type="submit" class="btn-primario">Guardar Cambios</button>
                </div>

            </form>

        </div>
    </main>

    <script src="<?= asset('public/js/login.js') ?>"></script>
    <script src="<?= asset('public/js/validaciones.js') ?>"></script>
</body>
</html>
