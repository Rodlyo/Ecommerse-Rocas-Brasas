// Filtra lo que se escribe (o se pega) en los campos:
//   data-solo="numeros" -> solo dígitos (DNI, teléfono)
//   data-solo="letras"  -> solo letras (con tildes, ñ, ü) y espacios (nombre)
// El servidor vuelve a validar todo; esto solo ayuda al usuario mientras escribe.
(function () {
    const filtros = {
        numeros: /\D/g,
        letras: /[^\p{L} ]/gu,
    };

    document.querySelectorAll('input[data-solo]').forEach(function (campo) {
        const filtro = filtros[campo.dataset.solo];
        if (!filtro) return;

        campo.addEventListener('input', function () {
            const valor = campo.value;
            const limpio = valor.replace(filtro, '');
            if (limpio === valor) return;

            // conservar la posición del cursor tras quitar caracteres
            const cursor = campo.selectionStart;
            const quitadosAntes = cursor === null
                ? 0
                : valor.slice(0, cursor).length - valor.slice(0, cursor).replace(filtro, '').length;

            campo.value = limpio;

            if (cursor !== null) {
                const nuevaPosicion = cursor - quitadosAntes;
                campo.setSelectionRange(nuevaPosicion, nuevaPosicion);
            }
        });
    });
})();
