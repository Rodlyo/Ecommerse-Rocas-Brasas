// Carrito de recojo en tienda (/menu)
(function () {
    const CLAVE = 'rocas_brasas_cart';
    const MAXIMO_POR_PLATO = 20;
    const IGV = 0.18;

    const baseUrl = document.querySelector('main[data-base-url]').dataset.baseUrl;

    // catálogo leído de las tarjetas (precios siempre actuales)
    const catalogo = new Map();
    document.querySelectorAll('.plato-card[data-id]').forEach(function (card) {
        catalogo.set(Number(card.dataset.id), {
            nombre: card.dataset.nombre,
            precio: Number(card.dataset.precio),
            imagen: card.dataset.imagen,
            stock: Number(card.dataset.stock),
        });
    });

    // elementos
    const el = {
        abrir: document.getElementById('carrito-abrir'),
        contador: document.getElementById('carrito-contador'),
        overlay: document.getElementById('carrito-overlay'),
        panel: document.getElementById('carrito-panel'),
        cerrar: document.getElementById('carrito-cerrar'),
        items: document.getElementById('carrito-items'),
        vacio: document.getElementById('carrito-vacio'),
        base: document.getElementById('carrito-base'),
        igv: document.getElementById('carrito-igv'),
        total: document.getElementById('carrito-total'),
        pedir: document.getElementById('carrito-pedir'),
        vaciar: document.getElementById('carrito-vaciar'),
        modal: document.getElementById('checkout-modal'),
        form: document.getElementById('checkout-form'),
        checkoutItems: document.getElementById('checkout-items'),
        checkoutTotal: document.getElementById('checkout-total'),
        checkoutTotalTexto: document.getElementById('checkout-total-texto'),
        metodo: document.getElementById('checkout-metodo'),
        qr: document.getElementById('checkout-qr'),
        qrMonto: document.getElementById('checkout-qr-monto'),
        confirmar: document.getElementById('checkout-confirmar'),
        toast: document.getElementById('toast'),
    };

    // ----- estado -----
    let carrito = cargar();

    function limite(id) {
        const plato = catalogo.get(id);
        return plato ? Math.min(plato.stock, MAXIMO_POR_PLATO) : 0;
    }

    function cargar() {
        let guardado = [];
        try {
            guardado = JSON.parse(localStorage.getItem(CLAVE)) || [];
        } catch (e) {
            guardado = [];
        }
        if (!Array.isArray(guardado)) return [];

        // descartar platos que ya no están en la carta y ajustar al stock
        return guardado
            .map(function (item) {
                const id = Number(item.id);
                return { id: id, cantidad: Math.min(Number(item.cantidad) || 0, limite(id)) };
            })
            .filter(function (item) { return item.cantidad > 0; });
    }

    function guardar() {
        try {
            localStorage.setItem(CLAVE, JSON.stringify(carrito));
        } catch (e) {
            // sin almacenamiento: el carrito vive solo en esta visita
        }
    }

    function totalUnidades() {
        return carrito.reduce(function (suma, item) { return suma + item.cantidad; }, 0);
    }

    function totalSoles() {
        return carrito.reduce(function (suma, item) {
            return suma + catalogo.get(item.id).precio * item.cantidad;
        }, 0);
    }

    function soles(valor) {
        return 'S/ ' + valor.toFixed(2);
    }

    // ----- acciones -----
    function anadir(id) {
        const item = carrito.find(function (i) { return i.id === id; });
        const actual = item ? item.cantidad : 0;

        if (actual >= limite(id)) {
            mostrarToast('No hay más unidades disponibles de este plato.', 'error');
            return;
        }

        if (item) {
            item.cantidad++;
        } else {
            carrito.push({ id: id, cantidad: 1 });
        }

        actualizar();
        mostrarToast('Añadido: ' + catalogo.get(id).nombre, 'exito');
        el.contador.classList.remove('pop');
        void el.contador.offsetWidth;
        el.contador.classList.add('pop');
    }

    function cambiarCantidad(id, cambio) {
        const item = carrito.find(function (i) { return i.id === id; });
        if (!item) return;

        item.cantidad = Math.min(item.cantidad + cambio, limite(id));
        if (item.cantidad <= 0) {
            carrito = carrito.filter(function (i) { return i.id !== id; });
        }
        actualizar();
    }

    function vaciar() {
        if (carrito.length === 0) {
            mostrarToast('Tu pedido ya está vacío.');
            return;
        }
        carrito = [];
        actualizar();
        mostrarToast('Pedido vaciado.');
    }

    function actualizar() {
        guardar();
        render();
    }

    // ----- render -----
    function render() {
        el.contador.textContent = totalUnidades();
        el.items.replaceChildren();

        const hayItems = carrito.length > 0;
        el.vacio.hidden = hayItems;
        el.items.hidden = !hayItems;

        carrito.forEach(function (item) {
            const plato = catalogo.get(item.id);

            const li = document.createElement('li');
            li.className = 'carrito-item';

            let imagen;
            if (plato.imagen) {
                imagen = document.createElement('img');
                imagen.src = plato.imagen;
                imagen.alt = '';
            } else {
                imagen = document.createElement('div');
            }
            imagen.className = 'carrito-item-imagen';

            const info = document.createElement('div');
            info.className = 'carrito-item-info';
            const nombre = document.createElement('p');
            nombre.className = 'carrito-item-nombre';
            nombre.textContent = plato.nombre;
            nombre.title = plato.nombre;
            const precio = document.createElement('p');
            precio.className = 'carrito-item-precio';
            precio.textContent = soles(plato.precio);
            info.append(nombre, precio);

            const cantidad = document.createElement('div');
            cantidad.className = 'carrito-item-cantidad';
            const menos = botonCantidad('−', 'Quitar una unidad de ' + plato.nombre, function () { cambiarCantidad(item.id, -1); });
            const numero = document.createElement('span');
            numero.textContent = item.cantidad;
            const mas = botonCantidad('+', 'Añadir una unidad de ' + plato.nombre, function () { cambiarCantidad(item.id, 1); });
            mas.disabled = item.cantidad >= limite(item.id);
            cantidad.append(menos, numero, mas);

            li.append(imagen, info, cantidad);
            el.items.append(li);
        });

        // los precios ya incluyen IGV
        const total = totalSoles();
        const base = total / (1 + IGV);
        el.base.textContent = soles(base);
        el.igv.textContent = soles(total - base);
        el.total.textContent = soles(total);
    }

    function botonCantidad(texto, etiqueta, accion) {
        const boton = document.createElement('button');
        boton.type = 'button';
        boton.textContent = texto;
        boton.setAttribute('aria-label', etiqueta);
        boton.addEventListener('click', accion);
        return boton;
    }

    function renderCheckout() {
        if (!el.checkoutItems) return;

        el.checkoutItems.replaceChildren();
        carrito.forEach(function (item) {
            const plato = catalogo.get(item.id);
            const li = document.createElement('li');
            const nombre = document.createElement('span');
            nombre.textContent = item.cantidad + '× ' + plato.nombre;
            const subtotal = document.createElement('span');
            subtotal.textContent = soles(plato.precio * item.cantidad);
            li.append(nombre, subtotal);
            el.checkoutItems.append(li);
        });
        el.checkoutTotal.textContent = soles(totalSoles());
        actualizarPago();
    }

    // QR simulado solo para Yape / Plin
    function esPagoQr() {
        return el.metodo && el.metodo.value === 'Yape/Plin';
    }

    function actualizarPago() {
        if (!el.metodo) return;

        const qr = esPagoQr();
        el.qr.hidden = !qr;
        el.qrMonto.textContent = soles(totalSoles());
        el.checkoutTotalTexto.textContent = qr ? 'Total a pagar por Yape / Plin' : 'Total a pagar en caja';
    }

    // ----- panel y modal -----
    function abrirPanel() {
        el.panel.classList.add('abierto');
        el.overlay.classList.add('abierto');
        el.panel.setAttribute('aria-hidden', 'false');
        el.abrir.setAttribute('aria-expanded', 'true');
        document.body.classList.add('sin-scroll');
        el.cerrar.focus();
    }

    function cerrarPanel() {
        el.panel.classList.remove('abierto');
        el.overlay.classList.remove('abierto');
        el.panel.setAttribute('aria-hidden', 'true');
        el.abrir.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('sin-scroll');
        el.abrir.focus();
    }

    function abrirCheckout() {
        if (carrito.length === 0) {
            mostrarToast('Añade al menos un plato antes de pedir.', 'error');
            return;
        }
        renderCheckout();
        el.modal.classList.add('abierto');
        el.modal.setAttribute('aria-hidden', 'false');
        const primero = el.modal.querySelector('select, a, button');
        if (primero) primero.focus();
    }

    function cerrarCheckout() {
        el.modal.classList.remove('abierto');
        el.modal.setAttribute('aria-hidden', 'true');
        el.pedir.focus();
    }

    // ----- enviar pedido -----
    async function enviarPedido(evento) {
        evento.preventDefault();
        if (carrito.length === 0) return;

        const datos = new FormData(el.form);
        el.confirmar.disabled = true;
        el.confirmar.textContent = 'Enviando...';

        try {
            const respuesta = await fetch(baseUrl + 'pedidos/crear', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    items: carrito,
                    hora_recojo: datos.get('hora_recojo'),
                    comprobante: datos.get('comprobante'),
                    metodo_pago: datos.get('metodo_pago'),
                }),
            });
            const resultado = await respuesta.json();

            if (resultado.ok) {
                const mensaje = esPagoQr()
                    ? 'Pedido #' + resultado.pedido_id + ' registrado. Muestra la captura de tu pago en caja al recoger.'
                    : 'Pedido #' + resultado.pedido_id + ' registrado. Recógelo en el local en ~25 min.';

                carrito = [];
                actualizar();
                el.form.reset();
                actualizarPago();
                cerrarCheckout();
                cerrarPanel();
                mostrarToast(mensaje, 'exito', 6000);
            } else if (resultado.login) {
                mostrarToast(resultado.mensaje, 'error');
                setTimeout(function () { window.location.href = baseUrl + 'login'; }, 1500);
            } else {
                mostrarToast(resultado.mensaje || 'No se pudo registrar el pedido.', 'error', 5000);
            }
        } catch (e) {
            mostrarToast('No se pudo conectar con el servidor. Inténtalo de nuevo.', 'error', 5000);
        } finally {
            el.confirmar.disabled = false;
            el.confirmar.textContent = 'Confirmar pedido';
        }
    }

    // ----- toast -----
    let temporizadorToast;
    function mostrarToast(mensaje, tipo, duracion) {
        el.toast.textContent = mensaje;
        el.toast.className = 'toast visible' + (tipo ? ' toast-' + tipo : '');
        clearTimeout(temporizadorToast);
        temporizadorToast = setTimeout(function () {
            el.toast.classList.remove('visible');
        }, duracion || 3000);
    }

    // ----- filtros -----
    const chips = document.querySelectorAll('.filtro-chip');
    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            const filtro = chip.dataset.filtro;

            chips.forEach(function (c) {
                const activo = c === chip;
                c.classList.toggle('activo', activo);
                c.setAttribute('aria-pressed', activo ? 'true' : 'false');
            });

            document.querySelectorAll('.plato-card[data-id]').forEach(function (card) {
                card.hidden = filtro !== 'todos' && card.dataset.categoria !== filtro;
            });
        });
    });

    // ----- eventos -----
    document.querySelectorAll('[data-anadir]').forEach(function (boton) {
        boton.addEventListener('click', function () {
            anadir(Number(boton.closest('.plato-card').dataset.id));
        });
    });

    el.abrir.addEventListener('click', abrirPanel);
    el.cerrar.addEventListener('click', cerrarPanel);
    el.overlay.addEventListener('click', cerrarPanel);
    el.pedir.addEventListener('click', abrirCheckout);
    el.vaciar.addEventListener('click', vaciar);

    el.modal.addEventListener('click', function (evento) {
        if (evento.target === el.modal) cerrarCheckout();
    });
    el.modal.querySelectorAll('[data-cerrar-checkout]').forEach(function (boton) {
        boton.addEventListener('click', cerrarCheckout);
    });

    if (el.form) {
        el.form.addEventListener('submit', enviarPedido);
        el.metodo.addEventListener('change', actualizarPago);
    }

    document.addEventListener('keydown', function (evento) {
        if (evento.key !== 'Escape') return;
        if (el.modal.classList.contains('abierto')) {
            cerrarCheckout();
        } else if (el.panel.classList.contains('abierto')) {
            cerrarPanel();
        }
    });

    render();
    guardar();
})();
