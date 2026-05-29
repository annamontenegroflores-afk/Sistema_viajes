<!-- TITLE -->
<div class="breadcome-area" style="margin-bottom: 20px;">
    <div class="breadcome-list">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="color: var(--text3); font-size: 12px;">Inicio / </span>
                <span style="font-weight: 600;">Gestión de Clientes</span>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newModal">+ Nuevo Cliente</button>
        </div>
    </div>
</div>

<!-- LIST -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Lista de Clientes</span>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Razón Social / Nombre</th>
                    <th>Tipo</th>
                    <th>NIT/CI</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($clientes as $r): ?>
                <tr>
                    <td class="mono">C-<?php echo str_pad($r->id_cliente, 3, '0', STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($r->razon_social_nombre); ?></td>
                    <td><?php echo htmlspecialchars($r->tipo_cliente ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($r->nit_ci); ?></td>
                    <td><?php echo htmlspecialchars($r->telefono); ?></td>
                    <td><?php echo htmlspecialchars($r->email ?? '-'); ?></td>
                    <td>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#edit_<?php echo $r->id_cliente; ?>">✏️</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#delete_<?php echo $r->id_cliente; ?>">🗑️</button>
                    </td>
                </tr>

                <!-- Modal Editar -->
                <div class="modal fade" id="edit_<?php echo $r->id_cliente; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background:#fff;">
                                <h4 class="modal-title" style="color:#8fa4b4;">Editar Cliente</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <form action="index.php?c=cliente&a=InsEditar&ac=editar" method="POST">
                                    <input type="hidden" name="id_cliente" value="<?php echo $r->id_cliente; ?>">
                                    <div class="form-group">
                                        <label>Razón Social / Nombre</label>
                                        <input type="text" name="razon_social_nombre" class="form-control" value="<?php echo htmlspecialchars($r->razon_social_nombre); ?>" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>NIT/CI</label>
                                            <input type="text" name="nit_ci" class="form-control" value="<?php echo htmlspecialchars($r->nit_ci); ?>">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Teléfono</label>
                                            <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($r->telefono); ?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Dirección</label>
                                        <textarea name="direccion" class="form-control"><?php echo htmlspecialchars($r->direccion); ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Persona de Contacto</label>
                                        <input type="text" name="atencio_a_contacto" class="form-control" value="<?php echo htmlspecialchars($r->atencio_a_contacto); ?>">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($r->email ?? ''); ?>">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Tipo Cliente</label>
                                            <select name="tipo_cliente" class="form-control">
                                                <option value="Persona" <?php echo ($r->tipo_cliente ?? '') == 'Persona' ? 'selected' : ''; ?>>Persona</option>
                                                <option value="Empresa" <?php echo ($r->tipo_cliente ?? '') == 'Empresa' ? 'selected' : ''; ?>>Empresa</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Eliminar -->
                <div class="modal fade" id="delete_<?php echo $r->id_cliente; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background: #fff; color: #8fa4b4;">
                                <h4 class="modal-title">Eliminar Cliente</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-center">¿Está seguro de eliminar?</p>
                                <h3 class="text-center"><?php echo htmlspecialchars($r->razon_social_nombre); ?></h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <a href="index.php?c=cliente&a=Eliminar&id=<?php echo $r->id_cliente; ?>" class="btn btn-danger">Eliminar</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Nuevo -->
<div class="modal fade" id="newModal" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background: #fff; color: #8fa4b4;">
                <h4 class="modal-title">Nuevo Cliente</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="index.php?c=cliente&a=InsEditar&ac=nuevo" method="POST">
                    <div class="form-group">
                        <label>Razón Social / Nombre</label>
                        <input type="text" name="razon_social_nombre" class="form-control" placeholder="Nombre o razón social" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>NIT/CI</label>
                            <input type="text" name="nit_ci" class="form-control" placeholder="NIT o Cédula">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" class="form-control" placeholder="Teléfono">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Dirección</label>
                        <textarea name="direccion" class="form-control" placeholder="Dirección"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Persona de Contacto</label>
                        <input type="text" name="atencio_a_contacto" class="form-control" placeholder="Nombre de contacto">
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Tipo Cliente</label>
                            <select name="tipo_cliente" class="form-control">
                                <option value="">Seleccione...</option>
                                <option value="Persona">Persona</option>
                                <option value="Empresa">Empresa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>