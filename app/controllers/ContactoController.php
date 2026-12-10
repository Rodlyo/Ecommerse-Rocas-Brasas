<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Usuario.php';

// Formulario de contacto SIMULADO: valida los datos y muestra la confirmación,
// pero no guarda ni envía el mensaje (Rocas Brasas es un proyecto ficticio).
class ContactoController extends Controller
{
    const ASUNTOS = ['Consulta', 'Pedido para eventos', 'Sugerencia', 'Reclamo'];

    // contacto
    public function index()
    {
        $formulario = $_SESSION['form_contacto'] ?? null;
        unset($_SESSION['form_contacto']);

        // si hay sesión, se rellenan los datos del usuario
        if ($formulario === null && !empty($_SESSION['usuario_id'])) {
            $usuario = (new Usuario())->buscarPorId($_SESSION['usuario_id']);
            if ($usuario) {
                $formulario = [
                    'nombre' => $usuario['nombre'],
                    'email' => $usuario['email'],
                    'telefono' => $usuario['telefono'],
                ];
            }
        }

        $asunto = $_GET['asunto'] ?? ($formulario['asunto'] ?? 'Consulta');

        $this->render('contacto/index', [
            'activo' => 'contacto',
            'negocio' => require __DIR__ . '/../../config/negocio.php',
            'asuntos' => self::ASUNTOS,
            'formulario' => $formulario ?? [],
            'asuntoElegido' => in_array($asunto, self::ASUNTOS, true) ? $asunto : 'Consulta',
            'aviso' => $this->tomarFlash(),
        ]);
    }

    // enviar (simulado)
    public function enviar()
    {
        $this->verificarCsrf();

        $datos = [
            'nombre' => Usuario::limpiarNombre($_POST['nombre'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telefono' => trim($_POST['telefono'] ?? ''),
            'asunto' => $_POST['asunto'] ?? '',
            'mensaje' => trim($_POST['mensaje'] ?? ''),
        ];

        $error = $this->validar($datos);

        if ($error !== null) {
            $_SESSION['form_contacto'] = $datos;
            $this->flash('error', $error);
            $this->redirigir('contacto#formulario-contacto');
        }

        $respuesta = $datos['asunto'] === 'Reclamo'
            ? '¡Gracias! Tu reclamo quedó registrado y te responderíamos en un plazo máximo de 15 días hábiles.'
            : '¡Gracias, ' . explode(' ', $datos['nombre'])[0] . '! Tu mensaje fue enviado.';

        $this->flash('exito', $respuesta . ' (Simulación: el mensaje no se guarda ni se envía.)');
        $this->redirigir('contacto#formulario-contacto');
    }

    // validar (devuelve el mensaje de error o null)
    private function validar($datos)
    {
        if ($datos['nombre'] === '' || $datos['email'] === '' || $datos['mensaje'] === '') {
            return 'Completa tu nombre, correo y mensaje';
        }

        if (mb_strlen($datos['nombre']) > Usuario::MAX_CARACTERES) {
            return 'El nombre no puede tener más de ' . Usuario::MAX_CARACTERES . ' caracteres';
        }

        if (!preg_match('/^[\p{L} ]+$/u', $datos['nombre'])) {
            return 'El nombre solo puede tener letras y espacios';
        }

        if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            return 'El correo electrónico no es válido';
        }

        if (mb_strlen($datos['email']) > Usuario::MAX_CARACTERES) {
            return 'El correo no puede tener más de ' . Usuario::MAX_CARACTERES . ' caracteres';
        }

        if ($datos['telefono'] !== '' && (!ctype_digit($datos['telefono']) || strlen($datos['telefono']) !== 9)) {
            return 'El teléfono debe tener 9 dígitos';
        }

        if (!in_array($datos['asunto'], self::ASUNTOS, true)) {
            return 'Elige un asunto';
        }

        $largo = mb_strlen($datos['mensaje']);
        if ($largo < 10 || $largo > 1000) {
            return 'El mensaje debe tener entre 10 y 1000 caracteres';
        }

        return null;
    }
}
