                <div class="seccion-titulo">
                    <h1>Gestión de Menú</h1>
                    <p>CRUD de platos: agregar, editar y eliminar productos del menú.</p>
                </div>

                <div class="formulario">
                    <div class="input-group">
                        <input type="text" placeholder="Nombre del plato">
                        <input type="number" placeholder="Stock">
                    </div>

                    <div class="input-group">
                        <select>
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                        <input type="text" placeholder="Precio">
                    </div>

                    <div class="input-group">
                        <input type="text" placeholder="Detalle / Descripción">
                        <input type="text" placeholder="URL de imagen">
                    </div>

                    <div>
                        <button class="btn-guardar">Agregar Plato</button>
                    </div>
                </div>

                <div class="tabla-contenedor">
                    <table class="tabla-crud">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>IMAGEN</th>
                                <th>NOMBRE DEL PLATO</th>
                                <th>STOCK</th>
                                <th>ESTADO</th>
                                <th>PRECIO</th>
                                <th>DETALLE / DESCRIPCIÓN</th>
                                <th>ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><span class="miniatura-vacia"></span></td>
                                <td><strong>Lomo Saltado</strong></td>
                                <td>20</td>
                                <td class="estado-activo">Activo</td>
                                <td>S/ 25.00</td>
                                <td>Carne de res con cebolla, tomate y papas fritas</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><span class="miniatura-vacia"></span></td>
                                <td><strong>Ceviche Clásico</strong></td>
                                <td>0</td>
                                <td class="estado-inactivo">Inactivo</td>
                                <td>S/ 30.00</td>
                                <td>Pescado fresco del día con ají limo y camote</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><span class="miniatura-vacia"></span></td>
                                <td><strong>Pollo a la Brasa</strong></td>
                                <td>15</td>
                                <td class="estado-activo">Activo</td>
                                <td>S/ 35.00</td>
                                <td>Pollo sazonado y asado al carbón, acompañado de papas fritas</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><span class="miniatura-vacia"></span></td>
                                <td><strong>Arroz con Pollo</strong></td>
                                <td>25</td>
                                <td class="estado-inactivo">Inactivo</td>
                                <td>S/ 20.00</td>
                                <td>Arroz blanco con trozos de pollo, verduras y especias</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><span class="miniatura-vacia"></span></td>
                                <td><strong>Seco de Res</strong></td>
                                <td>10</td>
                                <td class="estado-activo">Activo</td>
                                <td>S/ 28.00</td>
                                <td>Carne de res guisada con cilantro, acompañado de arroz y frijoles</td>
                                <td class="celda-acciones">
                                    <button class="btn-accion btn-editar">Editar</button>
                                    <button class="btn-accion btn-eliminar">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
