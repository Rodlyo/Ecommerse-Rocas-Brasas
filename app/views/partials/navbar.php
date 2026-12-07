<?php
$rol = $_SESSION['usuario_rol'] ?? null;
$logueado = !empty($_SESSION['usuario_id']);

$enlaces = [
    'inicio' => ['Inicio', BASE_URL],
    'menu' => ['Menú', BASE_URL . 'menu'],
    'pedidos' => ['Mis Pedidos', BASE_URL . 'pedidos'],
    'contacto' => ['Contacto', BASE_URL . 'contacto'],
];

if ($rol === 'cocina') {
    $enlaces['gestion-menu'] = ['Gestión Menú', BASE_URL . 'gestion-menu'];
    $enlaces['gestion-pedidos'] = ['Pedidos', BASE_URL . 'gestion-pedidos'];
}

if ($rol === 'admin') {
    $enlaces['dashboard'] = ['Dashboard', BASE_URL . 'admin'];
}
?>
<header class="navbar navbar-publico">
    <a class="navbar-logo" href="<?= BASE_URL ?>">
        <span class="logo-nombre">Rocas Brasas</span>
        <span class="logo-subtitulo">Pollos a la Brasa</span>
    </a>

    <nav class="nav-links">
        <?php foreach ($enlaces as $clave => [$texto, $url]): ?>
            <a href="<?= $url ?>" class="<?= $activo === $clave ? 'activo' : '' ?>"><?= $texto ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if ($logueado): ?>
        <div class="navbar-usuario">
            <a class="navbar-usuario-nombre" href="<?= BASE_URL ?>perfil" title="Editar perfil">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                <?= htmlspecialchars(explode(' ', $_SESSION['usuario_nombre'] ?? 'Usuario')[0]) ?>
            </a>
            <a class="btn-navbar btn-salir" href="<?= BASE_URL ?>logout">Cerrar sesión</a>
        </div>
    <?php else: ?>
        <a class="btn-navbar btn-entrar" href="<?= BASE_URL ?>login">Iniciar sesión</a>
    <?php endif; ?>
</header>
