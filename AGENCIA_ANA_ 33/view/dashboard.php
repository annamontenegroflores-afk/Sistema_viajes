<!-- DASHBOARD -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-accent" style="background:var(--blue-lt)"></div>
        <div class="stat-label">Total envíos</div>
        <div class="stat-val">1,284</div>
        <div class="stat-change up">▲ 12% este mes</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🚛</div>
        <div class="stat-accent" style="background:var(--orange)"></div>
        <div class="stat-label">En tránsito</div>
        <div class="stat-val" style="color:var(--info)">347</div>
        <div class="stat-change neutral">● Actualizado ahora</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✔</div>
        <div class="stat-accent" style="background:var(--teal)"></div>
        <div class="stat-label">Entregados hoy</div>
        <div class="stat-val" style="color:var(--success)">89</div>
        <div class="stat-change up">▲ 5% vs ayer</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-accent" style="background:var(--teal-lt)"></div>
        <div class="stat-label">Ingresos mes</div>
        <div class="stat-val">Bs 48.2K</div>
        <div class="stat-change up">▲ 8% vs anterior</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:16px;">
    <!-- Guías recientes -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Guías de envío recientes</span>
            <button class="btn btn-ghost btn-sm" onclick="location.href='index.php?c=guia&a=Index'">Ver todas →</button>
        </div>
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>N° Guía</th>
                        <th>Remitente</th>
                        <th>Destino</th>
                        <th>Monto</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Mostrar algunas guías si existen
                    if(isset($guias) && count($guias) > 0):
                        foreach(array_slice($guias, 0, 5) as $r): ?>
                        <tr>
                            <td class="mono"><?php echo htmlspecialchars($r->nro_guia_recibo); ?></td>
                            <td><?php echo htmlspecialchars($r->remitente ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($r->destino ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($r->monto_total_guia); ?></td>
                            <td><span class="badge badge-transit"><?php echo htmlspecialchars($r->estado_envio); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty">
                            <div class="empty-icon">📋</div>
                            <div class="empty-title">Sin guías registradas</div>
                            <div class="empty-sub">Crea tu primera guía de envío</div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick actions -->
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Acciones rápidas</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:8px;">
                <a href="index.php?c=guia&a=Index" class="btn btn-primary" style="justify-content:center;">+ Nueva guía</a>
                <a href="index.php?c=cliente&a=Index" class="btn btn-ghost" style="justify-content:center;">Gestionar Clientes</a>
                <a href="index.php?c=sucursal&a=Index" class="btn btn-ghost" style="justify-content:center;">Gestionar Sucursales</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Estado general</span></div>
            <div class="card-body" style="display:flex;flex-direction:column;gap:12px;">
                <div class="detail-row">
                    <span class="detail-key">Clientes activos</span>
                    <span class="detail-val"><?php echo isset($clientes) ? count($clientes) : 0; ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-key">Sucursales</span>
                    <span class="detail-val"><?php echo isset($sucursales) ? count($sucursales) : 0; ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-key">Tipos de servicio</span>
                    <span class="detail-val"><?php echo isset($tipo_servicios) ? count($tipo_servicios) : 0; ?></span>
                </div>
            </div>
        </div>
    </div>
</div>