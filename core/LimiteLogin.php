<?php

// Límite de intentos de login: tras 5 contraseñas incorrectas, ese correo queda
// bloqueado 5 minutos desde esa IP. Se guarda en archivos (storage/intentos/),
// no en la base de datos, y no se puede saltar borrando cookies.
class LimiteLogin
{
    const MAX_INTENTOS = 5;
    const SEGUNDOS_BLOQUEO = 300;   // 5 minutos
    const VENTANA = 900;            // si el último fallo fue hace más de 15 min, se empieza de cero

    // segundos de bloqueo que quedan (0 si no está bloqueado)
    public static function segundosBloqueado($email)
    {
        $archivo = self::archivo($email);
        if (!is_file($archivo)) {
            return 0;
        }

        $datos = json_decode((string) @file_get_contents($archivo), true);
        $restante = (int) ($datos['bloqueado_hasta'] ?? 0) - time();

        return max(0, $restante);
    }

    // registra un intento fallido y devuelve cuántos lleva
    public static function registrarFallo($email)
    {
        $archivo = self::archivo($email);
        $manejador = fopen($archivo, 'c+');
        if ($manejador === false) {
            return 0;
        }

        flock($manejador, LOCK_EX);

        $datos = json_decode(stream_get_contents($manejador), true) ?: [];
        $ahora = time();
        $bloqueoVencido = !empty($datos['bloqueado_hasta']) && $datos['bloqueado_hasta'] <= $ahora;
        $muyAntiguo = $ahora - (int) ($datos['ultimo'] ?? 0) > self::VENTANA;

        $intentos = ($bloqueoVencido || $muyAntiguo) ? 1 : (int) ($datos['intentos'] ?? 0) + 1;

        $datos = [
            'intentos' => $intentos,
            'ultimo' => $ahora,
            'bloqueado_hasta' => $intentos >= self::MAX_INTENTOS ? $ahora + self::SEGUNDOS_BLOQUEO : 0,
        ];

        ftruncate($manejador, 0);
        rewind($manejador);
        fwrite($manejador, json_encode($datos));
        fflush($manejador);
        flock($manejador, LOCK_UN);
        fclose($manejador);

        return $intentos;
    }

    // login correcto: se borra el contador
    public static function limpiar($email)
    {
        $archivo = self::archivo($email);
        if (is_file($archivo)) {
            @unlink($archivo);
        }
    }

    // un archivo por IP + correo; el nombre es un hash (no guarda el correo ni la IP en texto)
    private static function archivo($email)
    {
        $carpeta = __DIR__ . '/../storage/intentos';
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0775, true);
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
        $clave = hash('sha256', $ip . '|' . mb_strtolower(trim((string) $email)));

        return $carpeta . '/' . $clave . '.json';
    }
}
