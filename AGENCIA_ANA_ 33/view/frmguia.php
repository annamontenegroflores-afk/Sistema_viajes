<!-- TITLE -->
<div class="breadcome-area" style="margin-bottom: 20px;">
    <div class="breadcome-list">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <span style="color: var(--text3); font-size: 12px;">Inicio / </span>
                <span style="font-weight: 600;">Gestión de Guías de Envío</span>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newModal">+ Nueva Guía</button>
        </div>
    </div>
</div>

<!-- LIST -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Lista de Guías</span>
    </div>
    <div class="tbl-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nro Guía</th>
                    <th>Tracking</th>
                    <th>Remitente</th>
                    <th>Destinatario</th>
                    <th>Origen</th>
                    <th>Destino</th>
                    <th>Servicio</th>
                    <th>Monto</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($guias as $r): ?>
                <tr>
                    <td class="mono"><?php echo htmlspecialchars($r->nro_guia_recibo); ?></td>
                    <td class="mono"><?php echo htmlspecialchars($r->codigo_tracking); ?></td>
                    <td><?php echo htmlspecialchars($r->remitente); ?></td>
                    <td><?php echo htmlspecialchars($r->destinatario); ?></td>
                    <td><?php echo htmlspecialchars($r->origen); ?></td>
                    <td><?php echo htmlspecialchars($r->destino); ?></td>
                    <td><?php echo htmlspecialchars($r->nombre_servicio); ?></td>
                    <td><?php echo htmlspecialchars($r->monto_total_guia); ?></td>
                    <td><span class="badge badge-transit"><?php echo htmlspecialchars($r->estado_envio); ?></span></td>
                    <td>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#edit_<?php echo $r->id_guia; ?>">✏️</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-toggle="modal" data-target="#delete_<?php echo $r->id_guia; ?>">🗑️</button>
                    </td>
                </tr>

                <!-- Modal Editar -->
                <div class="modal fade" id="edit_<?php echo $r->id_guia; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header" style="background: #fff; color: #8fa4b4;">
                                <h4 class="modal-title">Editar Guía</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <form action="index.php?c=guia&a=InsEditar&ac=editar" method="POST">
                                    <input type="hidden" name="id_guia" value="<?php echo $r->id_guia; ?>">
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Remitente</label>
                                            <select name="id_remitente" class="form-control" required>
                                                <?php foreach($clientes as $cli): ?>
                                                    <option value="<?php echo $cli->id_cliente; ?>" <?php echo $cli->id_cliente == $r->id_remitente ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($cli->razon_social_nombre); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Destinatario</label>
                                            <select name="id_destinatario" class="form-control" required>
                                                <?php foreach($clientes as $cli): ?>
                                                    <option value="<?php echo $cli->id_cliente; ?>" <?php echo $cli->id_cliente == $r->id_destinatario ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($cli->razon_social_nombre); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Sucursal Origen</label>
                                            <select name="id_sucursal_origen" class="form-control" required>
                                                <?php foreach($sucursales as $suc): ?>
                                                    <option value="<?php echo $suc->id_sucursal; ?>" <?php echo $suc->id_sucursal == $r->id_sucursal_origen ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($suc->nombre_sucursal); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Sucursal Destino</label>
                                            <select name="id_sucursal_destino" class="form-control" required>
                                                <?php foreach($sucursales as $suc): ?>
                                                    <option value="<?php echo $suc->id_sucursal; ?>" <?php echo $suc->id_sucursal == $r->id_sucursal_destino ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($suc->nombre_sucursal); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Tipo de Servicio</label>
                                            <select name="id_tipo_servicio" class="form-control" required>
                                                <?php foreach($tipoServicios as $ts): ?>
                                                    <option value="<?php echo $ts->id_tipo_servicio; ?>" <?php echo $ts->id_tipo_servicio == $r->id_tipo_servicio ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($ts->nombre_servicio); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Estado</label>
                                            <select name="estado_envio" class="form-control">
                                                <option value="Admitido" <?php echo $r->estado_envio == 'Admitido' ? 'selected' : ''; ?>>Admitido</option>
                                                <option value="En Transito" <?php echo $r->estado_envio == 'En Transito' ? 'selected' : ''; ?>>En Tránsito</option>
                                                <option value="Entregado" <?php echo $r->estado_envio == 'Entregado' ? 'selected' : ''; ?>>Entregado</option>
                                                <option value="Devuelto" <?php echo $r->estado_envio == 'Devuelto' ? 'selected' : ''; ?>>Devuelto</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label>Fecha</label>
                                            <input type="date" name="fecha_admision" class="form-control" value="<?php echo htmlspecialchars($r->fecha_admision); ?>">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>Monto</label>
                                            <input type="number" name="monto_total_guia" class="form-control" value="<?php echo htmlspecialchars($r->monto_total_guia); ?>" step="0.01">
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
                <div class="modal fade" id="delete_<?php echo $r->id_guia; ?>" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h4 class="modal-title">Eliminar Guía</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <p class="text-center">¿Está seguro de eliminar?</p>
                                <h3 class="text-center"><?php echo htmlspecialchars($r->nro_guia_recibo); ?></h3>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                <a href="index.php?c=guia&a=Eliminar&id=<?php echo $r->id_guia; ?>" class="btn btn-danger">Eliminar</a>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: #fff; color: #8fa4b4;">
                <h4 class="modal-title">Nueva Guía de Envío</h4>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="index.php?c=guia&a=InsEditar&ac=nuevo" method="POST">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Remitente</label>
                            <select name="id_remitente" class="form-control" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($clientes as $cli): ?>
                                    <option value="<?php echo $cli->id_cliente; ?>"><?php echo htmlspecialchars($cli->razon_social_nombre); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Destinatario</label>
                            <select name="id_destinatario" class="form-control" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($clientes as $cli): ?>
                                    <option value="<?php echo $cli->id_cliente; ?>"><?php echo htmlspecialchars($cli->razon_social_nombre); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Sucursal Origen</label>
                            <select name="id_sucursal_origen" class="form-control" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($sucursales as $suc): ?>
                                    <option value="<?php echo $suc->id_sucursal; ?>"><?php echo htmlspecialchars($suc->nombre_sucursal); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Sucursal Destino</label>
                            <select name="id_sucursal_destino" class="form-control" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($sucursales as $suc): ?>
                                    <option value="<?php echo $suc->id_sucursal; ?>"><?php echo htmlspecialchars($suc->nombre_sucursal); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Tipo de Servicio</label>
                            <select name="id_tipo_servicio" class="form-control" required>
                                <option value="">Seleccione...</option>
                                <?php foreach($tipoServicios as $ts): ?>
                                    <option value="<?php echo $ts->id_tipo_servicio; ?>"><?php echo htmlspecialchars($ts->nombre_servicio); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Estado</label>
                            <select name="estado_envio" class="form-control">
                                <option value="Admitido">Admitido</option>
                                <option value="En Transito">En Tránsito</option>
                                <option value="Entregado">Entregado</option>
                                <option value="Devuelto">Devuelto</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Fecha</label>
                            <input type="date" name="fecha_admision" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Monto Total</label>
                            <input type="number" name="monto_total_guia" class="form-control" step="0.01" placeholder="0.00">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Guardar Guía</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>