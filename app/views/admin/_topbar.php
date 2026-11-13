            <header class="topbar">
                <div class="topbar-derecha">
                    <a class="btn-volver" href="<?= BASE_URL ?>">Volver al inicio</a>

                    <div class="usuario">
                        <div class="avatar"><?= strtoupper(substr($_SESSION['usuario_nombre'] ?? 'A', 0, 1)) ?></div>
                        <span><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? '') ?></span>
                    </div>
                </div>
            </header>
