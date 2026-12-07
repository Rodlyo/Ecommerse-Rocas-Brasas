<?php

// sesión
session_start();

// archivos
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/app/controllers/HomeController.php';
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';
require_once __DIR__ . '/app/controllers/PedidosController.php';
require_once __DIR__ . '/app/controllers/CocinaController.php';
require_once __DIR__ . '/app/controllers/PerfilController.php';
require_once __DIR__ . '/app/controllers/RecuperarController.php';
require_once __DIR__ . '/app/controllers/MenuController.php';
require_once __DIR__ . '/app/controllers/ContactoController.php';
require_once __DIR__ . '/app/controllers/PlatosController.php';

// url base
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_URL', $basePath === '' ? '/' : $basePath . '/');

// assets
function asset($ruta)
{
    return BASE_URL . $ruta . '?v=' . filemtime(__DIR__ . '/' . $ruta);
}

// csrf
function csrf_campo()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

// rutas
$router = new Router();

$router->get('', ['HomeController', 'index']);

// login
$router->get('login', ['AuthController', 'login']);
$router->post('login', ['AuthController', 'login']);

// registro
$router->get('registro', ['AuthController', 'registro']);
$router->post('registro', ['AuthController', 'registro']);

// logout
$router->get('logout', ['AuthController', 'logout']);

// pedidos
$router->get('pedidos', ['PedidosController', 'index']);
$router->post('pedidos/crear', ['PedidosController', 'crear']);
$router->post('pedidos/cancelar', ['PedidosController', 'cancelar']);
$router->post('pedidos/estado', ['PedidosController', 'estado']);

// cocina
$router->get('gestion-menu', ['CocinaController', 'gestionMenu']);
$router->get('gestion-pedidos', ['CocinaController', 'gestionPedidos']);

// platos (cocina y admin)
$router->post('platos/guardar', ['PlatosController', 'guardar']);
$router->post('platos/eliminar', ['PlatosController', 'eliminar']);

// perfil
$router->get('perfil', ['PerfilController', 'editar']);
$router->post('perfil', ['PerfilController', 'editar']);

// recuperar
$router->get('recuperar', ['RecuperarController', 'index']);

// contacto
$router->get('contacto', ['ContactoController', 'index']);
$router->post('contacto/enviar', ['ContactoController', 'enviar']);

// menu
$router->get('menu', ['MenuController', 'index']);

// admin
$router->get('admin', ['AdminController', 'inicio']);
$router->get('admin/usuarios', ['AdminController', 'usuarios']);
$router->post('admin/usuarios/guardar', ['AdminController', 'guardarUsuario']);
$router->post('admin/usuarios/eliminar', ['AdminController', 'eliminarUsuario']);
$router->get('admin/menu', ['AdminController', 'menu']);
$router->get('admin/pedidos', ['AdminController', 'pedidos']);

// iniciar
$url = $_GET['url'] ?? '';
$router->resolver($url, $_SERVER['REQUEST_METHOD']);
