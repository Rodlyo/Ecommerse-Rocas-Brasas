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

// url base
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_URL', $basePath === '' ? '/' : $basePath . '/');

// assets
function asset($ruta)
{
    return BASE_URL . $ruta . '?v=' . filemtime(__DIR__ . '/' . $ruta);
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

// cocina
$router->get('gestion-menu', ['CocinaController', 'gestionMenu']);

// perfil
$router->get('perfil', ['PerfilController', 'editar']);
$router->post('perfil', ['PerfilController', 'editar']);

// recuperar
$router->get('recuperar', ['RecuperarController', 'index']);

// menu
$router->get('menu', ['MenuController', 'index']);

// admin
$router->get('admin', ['AdminController', 'inicio']);
$router->get('admin/usuarios', ['AdminController', 'usuarios']);
$router->get('admin/menu', ['AdminController', 'menu']);
$router->get('admin/configuracion', ['AdminController', 'configuracion']);

// iniciar
$url = $_GET['url'] ?? '';
$router->resolver($url, $_SERVER['REQUEST_METHOD']);
