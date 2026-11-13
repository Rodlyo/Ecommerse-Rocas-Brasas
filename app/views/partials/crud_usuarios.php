                <div class="seccion-titulo">
                    <h1>Gestión de Usuarios</h1>
                    <p>CRUD de usuarios: agregar, editar y eliminar cuentas del sistema.</p>
                </div>

                <div class="formulario">
                    <div class="input-group">
                        <input type="text" id="nombre" placeholder="Nombre de Usuario">
                        <input type="text" id="correo" placeholder="Correo electrónico">
                    </div>
                    <div class="input-group">
                        <input type="text" id="telefono" placeholder="Teléfono">
                        <select id="rol">
                            <option value="">Selecciona un rol</option>
                            <option value="usuario">Usuario</option>
                            <option value="cocina">Cocina</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <input type="password" id="password" placeholder="Contraseña">
                        <input type="password" id="password2" placeholder="Confirmar contraseña">
                    </div>
                    <div>
                        <button type="button" id="btnRegistrar" class="btn-guardar">Registrar Usuario</button>
                    </div>
                </div>

                <div class="tabla-contenedor">
                    <table class="tabla-crud">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre de Usuario</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Rol</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="cuerpoTabla">
                            <tr>
                                <td class="col-id">1</td>
                                <td class="col-nombre"><strong>Usuario1</strong></td>
                                <td class="col-correo">usuario1@gmail.com</td>
                                <td class="col-telefono">911111111</td>
                                <td class="col-rol">Usuario</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-id">2</td>
                                <td class="col-nombre"><strong>Usuario2</strong></td>
                                <td class="col-correo">usuario2@gmail.com</td>
                                <td class="col-telefono">922222222</td>
                                <td class="col-rol">Cocina</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-id">3</td>
                                <td class="col-nombre"><strong>Usuario3</strong></td>
                                <td class="col-correo">usuario3@gmail.com</td>
                                <td class="col-telefono">933333333</td>
                                <td class="col-rol">Admin</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-id">4</td>
                                <td class="col-nombre"><strong>Usuario4</strong></td>
                                <td class="col-correo">usuario4@gmail.com</td>
                                <td class="col-telefono">944444444</td>
                                <td class="col-rol">Usuario</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-id">5</td>
                                <td class="col-nombre"><strong>Usuario5</strong></td>
                                <td class="col-correo">usuario5@gmail.com</td>
                                <td class="col-telefono">955555555</td>
                                <td class="col-rol">Cocina</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="col-id">6</td>
                                <td class="col-nombre"><strong>Usuario6</strong></td>
                                <td class="col-correo">usuario6@gmail.com</td>
                                <td class="col-telefono">966666666</td>
                                <td class="col-rol">Usuario</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
