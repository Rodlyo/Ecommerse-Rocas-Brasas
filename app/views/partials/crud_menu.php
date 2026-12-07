<?php
$e = function ($valor) {
    return htmlspecialchars((string) $valor);
};
$campo = function ($clave) use ($editando) {
    return htmlspecialchars((string) ($editando[$clave] ?? ''));
};
$enEdicion = !empty($editando['id']);
?>
                <div class="seccion-titulo">
                    <h1>Gestión de Menú</h1>
                    <p>CRUD de platos: agregar, editar y eliminar productos del menú.</p>
                </div>

                <?php if ($aviso): ?>
                    <div class="aviso aviso-<?= $e($aviso['tipo']) ?>" role="status"><?= $e($aviso['mensaje']) ?></div>
                <?php endif; ?>

                <form class="formulario" method="post" action="<?= BASE_URL ?>platos/guardar" id="form-plato">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="volver" value="<?= $e($volver) ?>">
                    <?php if ($enEdicion): ?>
                        <input type="hidden" name="id" value="<?= (int) $editando['id'] ?>">
                        <p class="formulario-modo">Editando el plato #<?= (int) $editando['id'] ?></p>
                    <?php endif; ?>

                    <div class="input-group">
                        <input type="text" name="nombre" placeholder="Nombre del plato" maxlength="100" required value="<?= $campo('nombre') ?>">
                        <select name="categoria" required>
                            <option value="">Categoría</option>
                            <?php foreach ($categorias as $clave => $texto): ?>
                                <option value="<?= $clave ?>" <?= ($editando['categoria'] ?? '') === $clave ? 'selected' : '' ?>><?= $texto ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="input-group">
                        <input type="number" name="stock" placeholder="Stock" min="0" step="1" required value="<?= $campo('stock') ?>">
                        <select name="estado">
                            <?php foreach ($estados as $estado): ?>
                                <option value="<?= $estado ?>" <?= ($editando['estado'] ?? 'Activo') === $estado ? 'selected' : '' ?>><?= $estado ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="precio" placeholder="Precio" min="0.10" step="0.01" required value="<?= $campo('precio') ?>">
                    </div>

                    <div class="input-group">
                        <input type="text" name="descripcion" placeholder="Detalle / Descripción" maxlength="255" value="<?= $campo('descripcion') ?>">
                        <input type="url" name="imagen" placeholder="URL de imagen (https://...)" maxlength="255" value="<?= $campo('imagen') ?>">
                    </div>

                    <div class="formulario-botones">
                        <button type="submit" class="btn-guardar"><?= $enEdicion ? 'Guardar Cambios' : 'Agregar Plato' ?></button>
                        <?php if ($enEdicion): ?>
                            <a class="btn-cancelar" href="<?= BASE_URL . $e($volver) ?>">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="tabla-contenedor">
                    <table class="tabla-crud">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>IMAGEN</th>
                                <th>NOMBRE DEL PLATO</th>
                                <th>CATEGORÍA</th>
                                <th>STOCK</th>
                                <th>ESTADO</th>
                                <th>PRECIO</th>
                                <th>DETALLE / DESCRIPCIÓN</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($platos)): ?>
                                <tr>
                                    <td colspan="9" class="tabla-vacia">Aún no hay platos registrados.</td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($platos as $plato): ?>
                                <tr>
                                    <td><?= (int) $plato['id'] ?></td>
                                    <td>
                                        <?php if (!empty($plato['imagen'])): ?>
                                            <img src="<?= $e($plato['imagen']) ?>" alt="">
                                        <?php else: ?>
                                            <span class="miniatura-vacia"></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= $e($plato['nombre']) ?></strong></td>
                                    <td><?= $e($categorias[$plato['categoria']] ?? $plato['categoria']) ?></td>
                                    <td><?= (int) $plato['stock'] ?></td>
                                    <td class="<?= $plato['estado'] === 'Activo' ? 'estado-activo' : 'estado-inactivo' ?>"><?= $e($plato['estado']) ?></td>
                                    <td>S/ <?= number_format((float) $plato['precio'], 2) ?></td>
                                    <td><?= $e($plato['descripcion']) ?></td>
                                    <td class="celda-acciones">
                                        <a class="btn-accion btn-editar" href="<?= BASE_URL . $e($volver) ?>?editar=<?= (int) $plato['id'] ?>#form-plato">Editar</a>
                                        <form class="form-inline" method="post" action="<?= BASE_URL ?>platos/eliminar" onsubmit="return confirm('¿Eliminar el plato &quot;<?= $e(addslashes($plato['nombre'])) ?>&quot;?');">
                                            <?= csrf_campo() ?>
                                            <input type="hidden" name="volver" value="<?= $e($volver) ?>">
                                            <input type="hidden" name="id" value="<?= (int) $plato['id'] ?>">
                                            <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
