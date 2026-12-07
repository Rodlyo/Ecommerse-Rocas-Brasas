<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Plato.php';

class PlatosController extends Controller
{
    const DESTINOS = ['gestion-menu', 'admin/menu'];

    // acceso cocina y admin
    public function __construct()
    {
        $this->requerirLogin(['cocina', 'admin']);
    }

    // crear o actualizar
    public function guardar()
    {
        $this->verificarCsrf();
        $volver = $this->volver();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT) ?: 0;
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'categoria' => $_POST['categoria'] ?? '',
            'stock' => trim($_POST['stock'] ?? ''),
            'estado' => $_POST['estado'] ?? '',
            'precio' => str_replace(',', '.', trim($_POST['precio'] ?? '')),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'imagen' => trim($_POST['imagen'] ?? ''),
        ];

        $platoModelo = new Plato();
        $error = $platoModelo->validar($datos);

        if ($error !== null) {
            // conservar lo escrito para no perderlo
            $_SESSION['form_plato'] = $datos + ['id' => $id];
            $this->flash('error', $error);
            $this->redirigir($volver);
        }

        if ($id) {
            if (!$platoModelo->buscarPorId($id)) {
                $this->flash('error', 'El plato no existe');
                $this->redirigir($volver);
            }

            $platoModelo->actualizar($id, $datos);
            $this->flash('exito', 'Plato "' . $datos['nombre'] . '" actualizado');
        } else {
            $platoModelo->crear($datos);
            $this->flash('exito', 'Plato "' . $datos['nombre'] . '" agregado');
        }

        $this->redirigir($volver);
    }

    // eliminar
    public function eliminar()
    {
        $this->verificarCsrf();
        $volver = $this->volver();

        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
        $error = $id ? (new Plato())->eliminar($id) : 'El plato no existe';

        if ($error !== null) {
            $this->flash('error', $error);
        } else {
            $this->flash('exito', 'Plato eliminado');
        }

        $this->redirigir($volver);
    }

    // datos de la vista de gestión (los usan CocinaController y AdminController)
    public static function datosVista($volver)
    {
        $platoModelo = new Plato();
        $editando = $_SESSION['form_plato'] ?? null;
        unset($_SESSION['form_plato']);

        if ($editando === null && isset($_GET['editar'])) {
            $id = filter_var($_GET['editar'], FILTER_VALIDATE_INT);
            $editando = $id ? ($platoModelo->buscarPorId($id) ?: null) : null;
        }

        $aviso = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return [
            'platos' => $platoModelo->listarTodos(),
            'categorias' => Plato::CATEGORIAS,
            'estados' => Plato::ESTADOS,
            'editando' => $editando,
            'aviso' => $aviso,
            'volver' => $volver,
        ];
    }

    private function volver()
    {
        $porDefecto = $_SESSION['usuario_rol'] === 'admin' ? 'admin/menu' : 'gestion-menu';
        return $this->destinoSeguro($_POST['volver'] ?? '', self::DESTINOS, $porDefecto);
    }
}
