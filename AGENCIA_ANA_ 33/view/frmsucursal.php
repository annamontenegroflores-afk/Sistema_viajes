<!-- TITLE -->
<div class="breadcome-area" style="margin-bottom: 20px;">
    <div class="breadcome-list">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="color: var(--text3); font-size: 12px;">Inicio / </span>
                <span style="font-weight: 600;">Gestión de Sucursales</span>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newModal">+ Nueva Sucursal</button>
        </div>
    </div>
</div>

<!-- LIST -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Lista de Sucursales</span>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Ciudad</th>
                    <th>Dirección</th>
                    <th>Teléfonos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($sucursales as $r): ?>
                <tr>
                    <td class="mono">S-<?php echo str_pad($r->id_sucursal, 2, '0', STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($r->nombre_sucursal); ?></td>
                    <td><?php echo htmlspecialchars($r->ciudad); ?></td>
                    <td><?php echo htmlspecialchars($r->direccion); ?></td>
                    <td><?php echo htmlspecialchars($r->telefonos); ?></td>
                    <td>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#edit_<?php echo $r->id_sucursal; ?>">✏️</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#delete_<?php echo $r->id_sucursal; ?>">🗑️</button>
                    </td>
                </tr>

                <!-- Modal Editar -->
                <div class="modal fade" id="edit_<?php echo $r->id_sucursal; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background: #fff; color: #8fa4b4;">
                                <h4 class="modal-title">Editar Sucursal</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <form action="index.php?c=sucursal&a=InsEditar&ac=editar" method="POST">
                                    <input type="hidden" name="id_sucursal" value="<?php echo $r->id_sucursal; ?>">
                                    <div class="form-group">
                                        <label>Nombre</label>
                                        <input type="text" name="nombre_sucursal" class="form-control" value="<?php echo htmlspecialchars($r->nombre_sucursal); ?>" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Ciudad</label>
                                            <input type="text" name="ciudad" class="form-control" value="<?php echo htmlspecialchars($r->ciudad); ?>">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Teléfonos</label>
                                            <input type="text" name="telefonos" class="form-control" value="<?php echo htmlspecialchars($r->telefonos); ?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Dirección</label>
                                        <textarea name="direccion" class="form-control"><?php echo htmlspecialchars($r->direccion); ?></textarea>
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
                <div class="modal fade" id="delete_<?php echo $r->id_sucursal; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h4 class="modal-title">Eliminar Sucursal</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-center">¿Está seguro de eliminar?</p>
                                <h3 class="text-center"><?php echo htmlspecialchars($r->nombre_sucursal); ?></h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <a href="index.php?c=sucursal&a=Eliminar&id=<?php echo $r->id_sucursal; ?>" class="btn btn-danger">Eliminar</a>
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
                <h4 class="modal-title">Nueva Sucursal</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="index.php?c=sucursal&a=InsEditar&ac=nuevo" method="POST">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre_sucursal" class="form-control" placeholder="Nombre de la sucursal" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Ciudad</label>
                            <input type="text" name="ciudad" class="form-control" placeholder="Ciudad">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Teléfonos</label>
                            <input type="text" name="telefonos" class="form-control" placeholder="Teléfonos">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Dirección</label>
                        <textarea name="direccion" class="form-control" placeholder="Dirección"></textarea>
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