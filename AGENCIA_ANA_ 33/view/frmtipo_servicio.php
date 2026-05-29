<!-- TITLE -->
<div class="breadcome-area" style="margin-bottom: 20px;">
    <div class="breadcome-list">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="color: var(--text3); font-size: 12px;">Inicio / </span>
                <span style="font-weight: 600;">Gestión de Tipos de Servicio</span>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newModal">+ Nuevo Tipo</button>
        </div>
    </div>
</div>

<!-- LIST -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Lista de Tipos de Servicio</span>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del Servicio</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tipoServicios as $r): ?>
                <tr>
                    <td class="mono">TS-<?php echo str_pad($r->id_tipo_servicio, 2, '0', STR_PAD_LEFT); ?></td>
                    <td><?php echo htmlspecialchars($r->nombre_servicio); ?></td>
                    <td><?php echo htmlspecialchars($r->descripcion ?? '-'); ?></td>
                    <td>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#edit_<?php echo $r->id_tipo_servicio; ?>">✏️</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#delete_<?php echo $r->id_tipo_servicio; ?>">🗑️</button>
                    </td>
                </tr>

                <!-- Modal Editar -->
                <div class="modal fade" id="edit_<?php echo $r->id_tipo_servicio; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header" style="background: #fff; color: #8fa4b4;">
                                <h4 class="modal-title">Editar Tipo de Servicio</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <form action="index.php?c=tipo_servicio&a=InsEditar&ac=editar" method="POST">
                                    <input type="hidden" name="id_tipo_servicio" value="<?php echo $r->id_tipo_servicio; ?>">
                                    <div class="form-group">
                                        <label>Nombre del Servicio</label>
                                        <input type="text" name="nombre_servicio" class="form-control" value="<?php echo htmlspecialchars($r->nombre_servicio); ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Descripción</label>
                                        <textarea name="descripcion" class="form-control"><?php echo htmlspecialchars($r->descripcion ?? ''); ?></textarea>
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
                <div class="modal fade" id="delete_<?php echo $r->id_tipo_servicio; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h4 class="modal-title">Eliminar Tipo de Servicio</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-center">¿Está seguro de eliminar?</p>
                                <h3 class="text-center"><?php echo htmlspecialchars($r->nombre_servicio); ?></h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <a href="index.php?c=tipo_servicio&a=Eliminar&id=<?php echo $r->id_tipo_servicio; ?>" class="btn btn-danger">Eliminar</a>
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
                <h4 class="modal-title">Nuevo Tipo de Servicio</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="index.php?c=tipo_servicio&a=InsEditar&ac=nuevo" method="POST">
                    <div class="form-group">
                        <label>Nombre del Servicio</label>
                        <input type="text" name="nombre_servicio" class="form-control" placeholder="Ej: Express, Regular, Carga Pesada" required>
                    </div>
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea name="descripcion" class="form-control" placeholder="Descripción del servicio"></textarea>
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