# Rocas Brasas

E-commerce para la pollería Rocas Brasas: carta en línea, cuentas de clientes y paneles para cocina y administración.

## Funcionalidades

- Página de inicio con la presentación del restaurante.
- Carta en línea con los platos activos, cargados desde la base de datos.
- Registro de clientes con validación de DNI (8 dígitos), teléfono (9 dígitos), correo y contraseña (mínimo 8 caracteres).
- Inicio y cierre de sesión con contraseñas cifradas.
- Tres roles de usuario: cliente, cocina y administrador, cada uno con su propio menú de navegación.
- Edición de perfil, con cambio de contraseña opcional.
- Panel de cocina para la gestión del menú.
- Panel de administración con resumen de ventas, gestión de usuarios y gestión del menú.

## Tecnologías

- PHP (sin frameworks), con arquitectura MVC propia
- MySQL / MariaDB mediante PDO
- HTML5, CSS3 y JavaScript
- Apache con URLs amigables (`.htaccess`)
- XAMPP como entorno local

## Estructura del proyecto

```
rocas-brasas/
├── index.php                  - Punto de entrada: carga archivos y define las rutas
├── .htaccess                  - Redirige todas las URLs a index.php
├── database.sql               - Base de datos con tablas y datos de prueba
│
├── config/
│   └── db.php                 - Conexión a MySQL
│
├── core/                      - Base del patrón MVC
│   ├── Router.php             - Asigna cada URL a su controlador
│   ├── Controller.php         - Controlador base (render, redirigir, acceso)
│   └── Model.php              - Modelo base con la conexión
│
├── app/
│   ├── controllers/           - Reciben la petición y llaman al modelo y la vista
│   │   ├── HomeController.php
│   │   ├── AuthController.php     - Login, registro y logout
│   │   ├── PerfilController.php
│   │   ├── MenuController.php
│   │   ├── PedidosController.php
│   │   ├── CocinaController.php
│   │   ├── AdminController.php
│   │   └── RecuperarController.php
│   │
│   ├── models/                - Consultas a la base de datos
│   │   ├── Usuario.php
│   │   └── Plato.php
│   │
│   └── views/                 - Pantallas en HTML + PHP
│       ├── home/              - Inicio
│       ├── menu/              - Carta
│       ├── auth/              - Login, registro y recuperar contraseña
│       ├── perfil/            - Editar perfil
│       ├── usuario/           - Mis pedidos
│       ├── cocina/            - Gestión del menú (cocina)
│       ├── admin/             - Panel de administración
│       └── partials/          - Navbar, footer y tablas reutilizables
│
└── public/                    - Archivos que carga el navegador
    ├── css/                   - Estilos por pantalla
    ├── js/                    - Mostrar contraseña y CRUD de usuarios
    └── img/                   - Imágenes del sitio
```
