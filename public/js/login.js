document.querySelectorAll('.mostrar').forEach(function (boton) {
    boton.addEventListener('click', function () {
        var input = document.getElementById(boton.dataset.target);
        var abierto = boton.querySelector('.icono-ojo-abierto');
        var cerrado = boton.querySelector('.icono-ojo-cerrado');
        var esPassword = input.type === 'password';

        input.type = esPassword ? 'text' : 'password';

        if (abierto) {
            abierto.style.display = esPassword ? 'none' : 'block';
            cerrado.style.display = esPassword ? 'block' : 'none';
        }
    });
});
