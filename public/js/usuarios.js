var cuerpoTabla = document.getElementById('cuerpoTabla');
var btnRegistrar = document.getElementById('btnRegistrar');

var inputNombre = document.getElementById('nombre');
var inputCorreo = document.getElementById('correo');
var inputTelefono = document.getElementById('telefono');
var inputRol = document.getElementById('rol');
var inputPassword = document.getElementById('password');
var inputPassword2 = document.getElementById('password2');

// Fila que se está editando (null cuando se está registrando uno nuevo)
var filaEnEdicion = null;

// El siguiente ID continúa a partir del más alto que ya hay en la tabla
var siguienteId = 1;
cuerpoTabla.querySelectorAll('.col-id').forEach(function (celda) {
    siguienteId = Math.max(siguienteId, parseInt(celda.textContent, 10) + 1);
});

btnRegistrar.addEventListener('click', function () {
    var nombre = inputNombre.value.trim();
    var correo = inputCorreo.value.trim();
    var telefono = inputTelefono.value.trim();
    var rol = inputRol.value;
    var password = inputPassword.value;
    var password2 = inputPassword2.value;

    if (!nombre || !correo || !telefono || !rol) {
        alert('Por favor, rellene todos los campos antes de registrar.');
        return;
    }

    if (correo.indexOf('@') === -1) {
        alert('Ingrese un correo electrónico válido.');
        return;
    }

    if (!/^\d{9}$/.test(telefono)) {
        alert('El teléfono debe tener 9 dígitos.');
        return;
    }

    // Al editar la contraseña es opcional; al registrar es obligatoria
    if (!filaEnEdicion && !password) {
        alert('Ingrese una contraseña.');
        return;
    }

    if (password !== password2) {
        alert('Las contraseñas no coinciden.');
        return;
    }

    var fila = filaEnEdicion;

    if (!fila) {
        fila = crearFila(siguienteId);
        cuerpoTabla.appendChild(fila);
        siguienteId++;
    }

    // Al editar se actualiza la misma fila, así conserva su ID
    fila.querySelector('.col-nombre strong').textContent = nombre;
    fila.querySelector('.col-correo').textContent = correo;
    fila.querySelector('.col-telefono').textContent = telefono;
    fila.querySelector('.col-rol').textContent = inputRol.options[inputRol.selectedIndex].text;
    fila.dataset.rol = rol;

    limpiarFormulario();
});

// Un solo listener para los botones de todas las filas, incluidas las nuevas
cuerpoTabla.addEventListener('click', function (e) {
    var fila = e.target.closest('tr');

    if (e.target.classList.contains('btn-editar')) {
        editarUsuario(fila);
    } else if (e.target.classList.contains('btn-eliminar')) {
        eliminarUsuario(fila);
    }
});

function crearFila(id) {
    var fila = document.createElement('tr');
    ['col-id', 'col-nombre', 'col-correo', 'col-telefono', 'col-rol'].forEach(function (clase) {
        var celda = document.createElement('td');
        celda.className = clase;
        fila.appendChild(celda);
    });
    fila.querySelector('.col-id').textContent = id;
    fila.querySelector('.col-nombre').appendChild(document.createElement('strong'));

    var acciones = document.createElement('td');
    acciones.className = 'celda-acciones';
    acciones.innerHTML =
        '<button class="btn-accion btn-editar">Editar</button> ' +
        '<button class="btn-accion btn-eliminar">Eliminar</button>';
    fila.appendChild(acciones);

    return fila;
}

function editarUsuario(fila) {
    filaEnEdicion = fila;

    inputNombre.value = fila.querySelector('.col-nombre').textContent;
    inputCorreo.value = fila.querySelector('.col-correo').textContent;
    inputTelefono.value = fila.querySelector('.col-telefono').textContent;
    inputRol.value = fila.dataset.rol || fila.querySelector('.col-rol').textContent.trim().toLowerCase();
    inputPassword.value = '';
    inputPassword2.value = '';

    btnRegistrar.textContent = 'Guardar Cambios';
    inputNombre.focus();
}

function eliminarUsuario(fila) {
    if (!confirm('¿Estás seguro de que deseas eliminar este usuario?')) {
        return;
    }

    if (fila === filaEnEdicion) {
        limpiarFormulario();
    }
    fila.remove();
}

function limpiarFormulario() {
    filaEnEdicion = null;
    inputNombre.value = '';
    inputCorreo.value = '';
    inputTelefono.value = '';
    inputRol.value = '';
    inputPassword.value = '';
    inputPassword2.value = '';
    btnRegistrar.textContent = 'Registrar Usuario';
}
