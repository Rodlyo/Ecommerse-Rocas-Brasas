# Rocas Brasas

E-commerce para la pollería Rocas Brasas: carta en línea con carrito de compras, pedidos para recojo en tienda, cuentas de clientes y paneles para cocina y administración.

> Rocas Brasas es un proyecto académico: los datos del local (dirección, teléfonos, redes) son ficticios.

## Funcionalidades

**Clientes**
- Página de inicio con carrusel de banners y presentación del restaurante.
- Carta en línea cargada desde la base de datos, con filtros por categoría.
- Carrito de compras con cantidades, cálculo de IGV (18 %) y control de stock; se conserva al recargar la página.
- Pedido para recojo en tienda: hora de recojo, boleta o factura y forma de pago (efectivo, tarjeta o Yape/Plin con QR de demostración).
- Mis Pedidos: historial con el estado de cada pedido y cancelación mientras está pendiente.
- Registro con validación de DNI (8 dígitos), teléfono (9 dígitos), correo y contraseña (mínimo 8 caracteres).
- Inicio y cierre de sesión con contraseñas cifradas, y edición de perfil.
- Página de contacto con ubicación, horario, preguntas frecuentes, Libro de Reclamaciones y formulario (simulado).

**Cocina**
- Gestión de pedidos: Pendiente → Preparando → Listo → Entregado, o cancelación con devolución de stock. La lista se actualiza cada 30 segundos.
- Gestión del menú: registrar, editar, activar/desactivar y eliminar platos.

**Administrador**
- Dashboard con datos reales: ventas y pedidos del día, usuarios, platos activos, ventas de los últimos 7 días, platos más vendidos y pedidos recientes.
- Gestión de usuarios: registrar, editar, asignar rol y eliminar cuentas.
- Gestión del menú y de pedidos, igual que cocina.

**Seguridad**
- Acceso por rol (cliente, cocina y administrador).
- Consultas preparadas con PDO, escape de HTML y tokens CSRF en los formularios de gestión.
- Límite de intentos de login: tras 5 contraseñas incorrectas, ese correo queda bloqueado 5 minutos desde esa IP.
- Validación de formularios en el navegador y en el servidor: nombre solo con letras, DNI y teléfono solo con números, y un máximo de 25 caracteres en nombre, correo y contraseña.

## Tecnologías

- PHP (sin frameworks), con arquitectura MVC propia
- MySQL / MariaDB mediante PDO
- HTML5, CSS3 y JavaScript sin librerías
- Apache con URLs amigables (`.htaccess`)
- XAMPP como entorno local

## Estructura del proyecto

```
rocas-brasas/
├── index.php                  - Punto de entrada: carga archivos, helpers y define las rutas
├── .htaccess                  - Redirige todas las URLs a index.php
├── .gitattributes             - Configuración de Git (clasificación de archivos)
├── database.sql               - Base de datos con tablas y datos de prueba
│
├── config/
│   ├── db.php                 - Conexión a MySQL
│   └── negocio.php            - Datos del local (ficticios) para la página de contacto
│
├── core/                      - Base del patrón MVC
│   ├── Router.php             - Asigna cada URL a su controlador
│   ├── Controller.php         - Controlador base (render, redirigir, acceso por rol, avisos, CSRF)
│   ├── Model.php              - Modelo base con la conexión
│   └── LimiteLogin.php        - Límite de intentos de login (5 fallos → 5 minutos de bloqueo)
│
├── storage/                   - Archivos privados del servidor (no accesibles desde el navegador)
│   ├── .htaccess              - Bloquea el acceso web a la carpeta
│   └── intentos/              - Intentos fallidos de login (no se suben al repositorio)
│
├── app/
│   ├── controllers/           - Reciben la petición y llaman al modelo y la vista
│   │   ├── HomeController.php
│   │   ├── AuthController.php       - Login, registro y logout
│   │   ├── PerfilController.php     - Editar perfil
│   │   ├── RecuperarController.php  - Recuperar contraseña (solo pantalla)
│   │   ├── MenuController.php       - Carta y carrito
│   │   ├── PedidosController.php    - Crear pedido, Mis Pedidos, cancelar y cambiar estado
│   │   ├── PlatosController.php     - Guardar y eliminar platos (cocina y admin)
│   │   ├── CocinaController.php     - Gestión de menú y pedidos (cocina)
│   │   ├── AdminController.php      - Dashboard, usuarios, menú y pedidos (admin)
│   │   └── ContactoController.php   - Página de contacto y formulario simulado
│   │
│   ├── models/                - Consultas a la base de datos
│   │   ├── Usuario.php
│   │   ├── Plato.php
│   │   └── Pedido.php
│   │
│   └── views/                 - Pantallas en HTML + PHP
│       ├── home/
│       │   └── index.php          - Inicio con carrusel
│       ├── menu/
│       │   └── index.php          - Carta, carrito y checkout
│       ├── contacto/
│       │   └── index.php          - Contacto, preguntas frecuentes y reclamaciones
│       ├── auth/
│       │   ├── login.php
│       │   ├── registro.php
│       │   └── recuperar.php
│       ├── perfil/
│       │   └── editar.php
│       ├── usuario/
│       │   └── pedidos.php        - Mis Pedidos
│       ├── cocina/
│       │   ├── menu.php           - Gestión del menú
│       │   └── pedidos.php        - Gestión de pedidos
│       ├── admin/
│       │   ├── inicio.php         - Dashboard
│       │   ├── usuarios.php       - Gestión de usuarios
│       │   ├── menu.php           - Gestión del menú
│       │   ├── pedidos.php        - Gestión de pedidos
│       │   ├── _sidebar.php       - Menú lateral del panel
│       │   └── _topbar.php        - Barra superior del panel
│       └── partials/              - Piezas reutilizables
│           ├── navbar.php
│           ├── footer.php
│           ├── crud_menu.php          - Formulario y tabla de platos
│           ├── crud_usuarios.php      - Formulario y tabla de usuarios
│           └── gestion_pedidos.php    - Tabla de pedidos (cocina y admin)
│
└── public/                    - Archivos que carga el navegador
    ├── css/
    │   ├── base.css           - Estilos generales y fuentes
    │   ├── navbar.css
    │   ├── footer.css
    │   ├── home.css           - Inicio y carrusel
    │   ├── carta.css          - Carta
    │   ├── carrito.css        - Carrito, checkout y pago con QR
    │   ├── pedidos.css        - Mis Pedidos y gestión de pedidos
    │   ├── contacto.css
    │   ├── menu.css           - Formularios y tablas de gestión
    │   ├── admin.css          - Panel de administración
    │   ├── auth.css
    │   ├── login.css
    │   ├── registro.css
    │   └── perfil.css
    ├── js/
    │   ├── carrito.js         - Carrito, filtros y envío del pedido
    │   ├── carrusel.js        - Carrusel de la página de inicio
    │   ├── login.js           - Mostrar u ocultar contraseña
    │   └── validaciones.js    - Solo letras en nombres y solo números en DNI y teléfono
    └── img/
        ├── carrusel1.png, carrusel2.png, carrusel3.png - Banners del carrusel
        ├── pollo-parrilla.jpg
        ├── restaurante-interior1.jpg
        └── qr-demo.svg        - QR de demostración para Yape/Plin
```
