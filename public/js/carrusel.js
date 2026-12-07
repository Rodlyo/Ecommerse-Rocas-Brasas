// Carrusel de banners de la página de inicio
(function () {
    const carrusel = document.querySelector('.carrusel');
    if (!carrusel) return;

    const pista = carrusel.querySelector('.carrusel-pista');
    const slides = carrusel.querySelectorAll('.carrusel-slide');
    const puntos = carrusel.querySelectorAll('.carrusel-punto');
    const anterior = carrusel.querySelector('.carrusel-anterior');
    const siguiente = carrusel.querySelector('.carrusel-siguiente');

    const INTERVALO = 5000;
    const reducirMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let actual = 0;
    let temporizador = null;
    let pausado = false;

    // ----- mostrar una diapositiva -----
    function irA(indice) {
        actual = (indice + slides.length) % slides.length; // en bucle
        pista.style.transform = 'translateX(-' + actual * 100 + '%)';

        slides.forEach(function (slide, i) {
            if (i === actual) {
                slide.removeAttribute('aria-hidden');
            } else {
                slide.setAttribute('aria-hidden', 'true');
            }
        });

        puntos.forEach(function (punto, i) {
            if (i === actual) {
                punto.setAttribute('aria-current', 'true');
            } else {
                punto.removeAttribute('aria-current');
            }
        });
    }

    // ----- autoplay -----
    function iniciar() {
        detener();
        if (reducirMovimiento || pausado || document.hidden) return;
        temporizador = setInterval(function () {
            irA(actual + 1);
        }, INTERVALO);
    }

    function detener() {
        clearInterval(temporizador);
        temporizador = null;
    }

    // al navegar a mano, el contador de 5 s vuelve a empezar
    function navegar(indice) {
        irA(indice);
        iniciar();
    }

    // ----- controles -----
    if (anterior) anterior.addEventListener('click', function () { navegar(actual - 1); });
    if (siguiente) siguiente.addEventListener('click', function () { navegar(actual + 1); });

    puntos.forEach(function (punto, i) {
        punto.addEventListener('click', function () { navegar(i); });
    });

    carrusel.addEventListener('keydown', function (evento) {
        if (evento.key === 'ArrowLeft') {
            evento.preventDefault();
            navegar(actual - 1);
        } else if (evento.key === 'ArrowRight') {
            evento.preventDefault();
            navegar(actual + 1);
        }
    });

    // ----- pausa con el mouse encima o con el foco dentro -----
    carrusel.addEventListener('mouseenter', function () { pausado = true; detener(); });
    carrusel.addEventListener('mouseleave', function () { pausado = false; iniciar(); });
    carrusel.addEventListener('focusin', function () { pausado = true; detener(); });
    carrusel.addEventListener('focusout', function (evento) {
        if (!carrusel.contains(evento.relatedTarget)) {
            pausado = false;
            iniciar();
        }
    });

    // pestaña oculta: no avanzar
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
            detener();
        } else {
            iniciar();
        }
    });

    // ----- deslizar en pantallas táctiles -----
    let inicioX = null;
    let inicioY = null;

    carrusel.addEventListener('touchstart', function (evento) {
        inicioX = evento.touches[0].clientX;
        inicioY = evento.touches[0].clientY;
        detener();
    }, { passive: true });

    carrusel.addEventListener('touchend', function (evento) {
        if (inicioX === null) return;

        const dx = evento.changedTouches[0].clientX - inicioX;
        const dy = evento.changedTouches[0].clientY - inicioY;

        // solo si el gesto es más horizontal que vertical y supera 50 px
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
            navegar(dx < 0 ? actual + 1 : actual - 1);
        } else {
            iniciar();
        }

        inicioX = null;
        inicioY = null;
    }, { passive: true });

    irA(0);
    iniciar();
})();
