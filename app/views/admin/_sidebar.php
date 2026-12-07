        <aside class="sidebar">
            <a class="logo" href="<?= BASE_URL ?>admin">
                <div class="logo-circulo">R</div>
                <span>Rocas Brasas</span>
            </a>

            <nav class="nav">
                <p class="nav-titulo">Operaciones</p>
                <ul>
                    <li>
                        <a href="<?= BASE_URL ?>admin" class="<?= $activo === 'inicio' ? 'activo' : '' ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5 12 3l9 6.5"></path><path d="M5 10v10h14V10"></path><path d="M9 20v-6h6v6"></path></svg>
                            Inicio
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>admin/usuarios" class="<?= $activo === 'usuarios' ? 'activo' : '' ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            Gestión Usuarios
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>admin/menu" class="<?= $activo === 'menu' ? 'activo' : '' ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
                            Gestión Menú
                        </a>
                    </li>
                    <li>
                        <a href="<?= BASE_URL ?>admin/pedidos" class="<?= $activo === 'pedidos' ? 'activo' : '' ?>">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1"></rect><line x1="9" y1="12" x2="15" y2="12"></line><line x1="9" y1="16" x2="13" y2="16"></line></svg>
                            Pedidos
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
