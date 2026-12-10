// Menú ☰ del navbar (tablet y celular)
(function () {
    const boton = document.querySelector('.navbar-toggle');
    const menu = document.getElementById('navbar-menu');
    if (!boton || !menu) return;

    function abrir() {
        menu.classList.add('abierto');
        boton.setAttribute('aria-expanded', 'true');
        boton.setAttribute('aria-label', 'Cerrar menú');
    }

    function cerrar() {
        menu.classList.remove('abierto');
        boton.setAttribute('aria-expanded', 'false');
        boton.setAttribute('aria-label', 'Abrir menú');
    }

    boton.addEventListener('click', function () {
        if (menu.classList.contains('abierto')) {
            cerrar();
        } else {
            abrir();
        }
    });

    // cerrar con Esc
    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape' && menu.classList.contains('abierto')) {
            cerrar();
            boton.focus();
        }
    });

    // cerrar al tocar fuera del menú
    document.addEventListener('click', function (evento) {
        if (menu.classList.contains('abierto') && !menu.contains(evento.target) && !boton.contains(evento.target)) {
            cerrar();
        }
    });

    // si la pantalla vuelve a ser ancha (por ejemplo, al girar la tablet), se cierra
    window.matchMedia('(min-width: 901px)').addEventListener('change', function (evento) {
        if (evento.matches) cerrar();
    });
})();
