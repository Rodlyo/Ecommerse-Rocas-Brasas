<?php
$e = function ($valor) {
    return htmlspecialchars((string) $valor);
};
$campo = function ($clave) use ($formulario) {
    return htmlspecialchars((string) ($formulario[$clave] ?? ''));
};
$preguntas = [
    ['¿Cuánto tarda mi pedido?', 'Entre 20 y 30 minutos desde que lo confirmas. Al hacer el pedido eliges la hora de recojo, y en Mis Pedidos puedes ver cuándo está listo.'],
    ['¿Tienen delivery?', 'Por ahora solo trabajamos con recojo en tienda: pides en la web y lo recoges calientito en el local, sin filas.'],
    ['¿Qué formas de pago aceptan?', 'Efectivo y tarjeta de débito o crédito en caja, o Yape / Plin escaneando el QR al confirmar tu pedido (muestra la captura al recoger).'],
    ['¿Cómo pido factura?', 'Al confirmar tu pedido elige "Factura" como comprobante y presenta tu RUC y razón social en caja al recoger.'],
    ['¿Puedo cancelar un pedido?', 'Sí, desde Mis Pedidos, mientras el pedido siga en estado Pendiente. Si ya se está preparando, comunícate con el local.'],
    ['¿Hacen pedidos para eventos?', 'Sí, para cumpleaños, reuniones o eventos de empresa. Escríbenos con el asunto "Pedido para eventos" indicando fecha y cantidad de personas.'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rocas Brasas - Contacto</title>
    <link rel="stylesheet" href="<?= asset('public/css/base.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/contacto.css') ?>">
    <link rel="stylesheet" href="<?= asset('public/css/footer.css') ?>">
</head>
<body>

    <?php include __DIR__ . '/../partials/navbar.php'; ?>

    <main class="contacto">
        <div class="contacto-columna">

            <header class="contacto-encabezado">
                <h1>Contacto</h1>
                <p>Estamos para ayudarte. Visítanos, llámanos o escríbenos y te respondemos pronto.</p>
                <?php if ($negocio['demo']): ?>
                    <span class="contacto-demo">Datos de demostración: Rocas Brasas es un proyecto ficticio</span>
                <?php endif; ?>
            </header>

            <!-- ubicación -->
            <section class="contacto-seccion" aria-labelledby="titulo-ubicacion">
                <h2 id="titulo-ubicacion">Dónde estamos</h2>
                <p class="contacto-destacado"><?= $e($negocio['direccion']) ?></p>
                <p><?= $e($negocio['distrito']) ?> · <?= $e($negocio['referencia']) ?></p>
                <div class="contacto-mapa">
                    <iframe
                        src="https://maps.google.com/maps?q=<?= rawurlencode($negocio['mapa']) ?>&z=15&output=embed"
                        title="Mapa de ubicación referencial de <?= $e($negocio['nombre']) ?>"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a class="contacto-enlace" href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($negocio['mapa']) ?>" target="_blank" rel="noopener">Cómo llegar →</a>
            </section>

            <!-- horario -->
            <section class="contacto-seccion" aria-labelledby="titulo-horario">
                <h2 id="titulo-horario">Horario de atención</h2>
                <dl class="contacto-lista">
                    <?php foreach ($negocio['horario'] as [$dias, $horas]): ?>
                        <div><dt><?= $e($dias) ?></dt><dd><?= $e($horas) ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <p class="contacto-nota">Los pedidos web se reciben hasta 30 minutos antes del cierre.</p>
            </section>

            <!-- teléfono, correo y redes -->
            <section class="contacto-seccion" aria-labelledby="titulo-canales">
                <h2 id="titulo-canales">Llámanos o escríbenos</h2>
                <dl class="contacto-lista">
                    <div><dt>Teléfono</dt><dd><?= $e($negocio['telefono']) ?></dd></div>
                    <div><dt>WhatsApp</dt><dd><?= $e($negocio['whatsapp']) ?></dd></div>
                    <div><dt>Correo</dt><dd><?= $e($negocio['email']) ?></dd></div>
                    <div><dt>Instagram</dt><dd><?= $e($negocio['instagram']) ?></dd></div>
                    <div><dt>Facebook</dt><dd><?= $e($negocio['facebook']) ?></dd></div>
                </dl>
            </section>

            <!-- preguntas frecuentes -->
            <section class="contacto-seccion" aria-labelledby="titulo-faq">
                <h2 id="titulo-faq">Preguntas frecuentes</h2>
                <div class="contacto-faq">
                    <?php foreach ($preguntas as [$pregunta, $respuesta]): ?>
                        <details>
                            <summary><?= $e($pregunta) ?></summary>
                            <p><?= $e($respuesta) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- libro de reclamaciones -->
            <section class="contacto-seccion" aria-labelledby="titulo-reclamaciones">
                <h2 id="titulo-reclamaciones">Libro de Reclamaciones</h2>
                <p>Conforme al Código de Protección y Defensa del Consumidor, puedes registrar un reclamo o una queja. Te responderemos en un plazo máximo de 15 días hábiles.</p>
                <a class="contacto-enlace" href="<?= BASE_URL ?>contacto?asunto=Reclamo#formulario-contacto">Registrar un reclamo →</a>
            </section>

            <!-- formulario -->
            <section class="contacto-seccion contacto-formulario" id="formulario-contacto" aria-labelledby="titulo-formulario">
                <h2 id="titulo-formulario">Envíanos un mensaje</h2>
                <p>Consultas, sugerencias, pedidos para eventos o reclamos. Te respondemos por correo.</p>
                <p class="contacto-nota">Formulario de demostración: los mensajes no se guardan ni se envían.</p>

                <?php if ($aviso): ?>
                    <div class="contacto-aviso contacto-aviso-<?= $e($aviso['tipo']) ?>" role="status"><?= $e($aviso['mensaje']) ?></div>
                <?php endif; ?>

                <form method="post" action="<?= BASE_URL ?>contacto/enviar">
                    <?= csrf_campo() ?>
                    <label>Nombre completo *
                        <input type="text" name="nombre" maxlength="25" data-solo="letras" title="Solo letras y espacios (máximo 25)" required value="<?= $campo('nombre') ?>">
                    </label>
                    <div class="contacto-fila">
                        <label>Correo electrónico *
                            <input type="email" name="email" maxlength="25" required value="<?= $campo('email') ?>">
                        </label>
                        <label>Teléfono
                            <input type="text" name="telefono" inputmode="numeric" data-solo="numeros" pattern="\d{9}" maxlength="9" title="9 dígitos" placeholder="Opcional" value="<?= $campo('telefono') ?>">
                        </label>
                    </div>
                    <label>Asunto *
                        <select name="asunto" required>
                            <?php foreach ($asuntos as $asunto): ?>
                                <option value="<?= $e($asunto) ?>" <?= $asunto === $asuntoElegido ? 'selected' : '' ?>><?= $e($asunto) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>Mensaje *
                        <textarea name="mensaje" rows="6" minlength="10" maxlength="1000" required placeholder="Cuéntanos en qué podemos ayudarte"><?= $campo('mensaje') ?></textarea>
                    </label>
                    <button type="submit" class="contacto-boton">Enviar mensaje</button>
                </form>
            </section>

        </div>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <script src="<?= asset('public/js/validaciones.js') ?>"></script>
</body>
</html>
