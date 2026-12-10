<?php
$e = function ($valor) {
    return htmlspecialchars((string) $valor);
};
$campo = function ($clave) use ($editando) {
    return htmlspecialchars((string) ($editando[$clave] ?? ''));
};
$enEdicion = !empty($editando['id']);
$miId = (int) $_SESSION['usuario_id'];
?>
                <div class="seccion-titulo">
                    <h1>Gestión de Usuarios</h1>
                    <p>CRUD de usuarios: agregar, editar y eliminar cuentas del sistema.</p>
                </div>

                <?php if ($aviso): ?>
                    <div class="aviso aviso-<?= $e($aviso['tipo']) ?>" role="status"><?= $e($aviso['mensaje']) ?></div>
                <?php endif; ?>

                <form class="formulario" method="post" action="<?= BASE_URL ?>admin/usuarios/guardar" id="form-usuario" autocomplete="off">
                    <?= csrf_campo() ?>
                    <?php if ($enEdicion): ?>
                        <input type="hidden" name="id" value="<?= (int) $editando['id'] ?>">
                        <p class="formulario-modo">Editando el usuario #<?= (int) $editando['id'] ?> · deja la contraseña vacía para no cambiarla</p>
                    <?php endif; ?>

                    <div class="input-group">
                        <input type="text" name="nombre" placeholder="Nombre completo (solo letras)" maxlength="25" data-solo="letras" title="Solo letras y espacios (máximo 25)" required value="<?= $campo('nombre') ?>">
                        <input type="email" name="email" placeholder="Correo electrónico" maxlength="25" required value="<?= $campo('email') ?>">
                    </div>
                    <div class="input-group">
                        <input type="text" name="dni" placeholder="DNI (8 dígitos)" inputmode="numeric" data-solo="numeros" pattern="\d{8}" maxlength="8" title="8 dígitos" required value="<?= $campo('dni') ?>">
                        <input type="text" name="telefono" placeholder="Teléfono (9 dígitos)" inputmode="numeric" data-solo="numeros" pattern="\d{9}" maxlength="9" title="9 dígitos" required value="<?= $campo('telefono') ?>">
                        <select name="rol" required>
                            <option value="">Selecciona un rol</option>
                            <?php foreach ($roles as $clave => $texto): ?>
                                <option value="<?= $clave ?>" <?= ($editando['rol'] ?? '') === $clave ? 'selected' : '' ?>><?= $texto ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="<?= $enEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña (8 a 25 caracteres)' ?>" minlength="8" maxlength="25" autocomplete="new-password" <?= $enEdicion ? '' : 'required' ?>>
                        <input type="password" name="confirmar" placeholder="Confirmar contraseña" minlength="8" maxlength="25" autocomplete="new-password" <?= $enEdicion ? '' : 'required' ?>>
                    </div>
                    <div class="formulario-botones">
                        <button type="submit" class="btn-guardar"><?= $enEdicion ? 'Guardar Cambios' : 'Registrar Usuario' ?></button>
                        <?php if ($enEdicion): ?>
                            <a class="btn-cancelar" href="<?= BASE_URL ?>admin/usuarios">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="tabla-contenedor">
                    <table class="tabla-crud">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>DNI</th>
                                <th>Teléfono</th>
                                <th>Rol</th>
                                <th>Pedidos</th>
                                <th>Registrado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <?php $esYo = (int) $usuario['id'] === $miId; ?>
                                <tr>
                                    <td><?= (int) $usuario['id'] ?></td>
                                    <td><strong><?= $e($usuario['nombre']) ?></strong><?= $esYo ? ' <span class="etiqueta-tu">(tú)</span>' : '' ?></td>
                                    <td><?= $e($usuario['email']) ?></td>
                                    <td><?= $e($usuario['dni']) ?></td>
                                    <td><?= $e($usuario['telefono']) ?></td>
                                    <td><?= $e($roles[$usuario['rol']] ?? $usuario['rol']) ?></td>
                                    <td><?= (int) $usuario['pedidos'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($usuario['creado_en'])) ?></td>
                                    <td class="celda-acciones">
                                        <a class="btn-accion btn-editar" href="<?= BASE_URL ?>admin/usuarios?editar=<?= (int) $usuario['id'] ?>#form-usuario">Editar</a>
                                        <?php if (!$esYo): ?>
                                            <form class="form-inline" method="post" action="<?= BASE_URL ?>admin/usuarios/eliminar" onsubmit="return confirm('¿Eliminar la cuenta de &quot;<?= $e(addslashes($usuario['nombre'])) ?>&quot;?');">
                                                <?= csrf_campo() ?>
                                                <input type="hidden" name="id" value="<?= (int) $usuario['id'] ?>">
                                                <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
