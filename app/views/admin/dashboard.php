<?php
/**
 * Vista de Dashboard de Administración - dashboard.php
 */
?>
<div class="dashboard-wrapper">
    <div class="dashboard-header" style="margin-bottom: 30px;">
        <h1 style="color: white; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; margin: 0;">DASHBOARD <span class="neon-text">ADMINISTRATIVO</span></h1>
        <p style="color: #aaa; margin: 5px 0 0 0;">Resumen general de métricas comerciales y estado de Nexus Gaming.</p>
    </div>

    <!-- Tarjetas de KPIs -->
    <section class="kpis-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <!-- Ingresos Totales -->
        <div class="kpi-card" style="background: var(--card-bg); border-left: 5px solid var(--accent-color); border-radius: 8px; padding: 25px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); border-top: 1px solid #333; border-right: 1px solid #333; border-bottom: 1px solid #333;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="color: #888; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Ingresos de Ventas</span>
                    <h3 style="color: white; font-size: 1.8rem; margin: 10px 0 0 0; font-family: 'Montserrat', sans-serif;">$<?= number_format($totalIngresos, 2) ?></h3>
                </div>
                <i class="fas fa-dollar-sign" style="font-size: 2rem; color: var(--accent-color); opacity: 0.8;"></i>
            </div>
        </div>

        <!-- Pedidos Consolidados -->
        <div class="kpi-card" style="background: var(--card-bg); border-left: 5px solid var(--primary-color); border-radius: 8px; padding: 25px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); border-top: 1px solid #333; border-right: 1px solid #333; border-bottom: 1px solid #333;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="color: #888; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Pedidos Totales</span>
                    <h3 style="color: white; font-size: 1.8rem; margin: 10px 0 0 0; font-family: 'Montserrat', sans-serif;"><?= $totalPedidos ?></h3>
                </div>
                <i class="fas fa-receipt" style="font-size: 2rem; color: var(--primary-color); opacity: 0.8;"></i>
            </div>
        </div>

        <!-- Productos en Catálogo -->
        <div class="kpi-card" style="background: var(--card-bg); border-left: 5px solid #a832a8; border-radius: 8px; padding: 25px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); border-top: 1px solid #333; border-right: 1px solid #333; border-bottom: 1px solid #333;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="color: #888; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Artículos Activos</span>
                    <h3 style="color: white; font-size: 1.8rem; margin: 10px 0 0 0; font-family: 'Montserrat', sans-serif;"><?= $totalProductos ?></h3>
                </div>
                <i class="fas fa-box-open" style="font-size: 2rem; color: #a832a8; opacity: 0.8;"></i>
            </div>
        </div>

        <!-- Clientes Registrados -->
        <div class="kpi-card" style="background: var(--card-bg); border-left: 5px solid #ff4757; border-radius: 8px; padding: 25px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); border-top: 1px solid #333; border-right: 1px solid #333; border-bottom: 1px solid #333;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <span style="color: #888; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Usuarios del Sistema</span>
                    <h3 style="color: white; font-size: 1.8rem; margin: 10px 0 0 0; font-family: 'Montserrat', sans-serif;"><?= $totalUsuarios ?></h3>
                </div>
                <i class="fas fa-users" style="font-size: 2rem; color: #ff4757; opacity: 0.8;"></i>
            </div>
        </div>
    </section>

    <!-- Alertas de Inventario Crítico -->
    <section class="alert-section" style="background: var(--card-bg); border: 1px solid #ff4757; border-radius: 12px; padding: 30px; box-shadow: 0 0 15px rgba(255, 71, 87, 0.15);">
        <div style="display: flex; align-items: center; margin-bottom: 20px;">
            <i class="fas fa-exclamation-triangle" style="color: #ff4757; font-size: 1.8rem; margin-right: 15px;"></i>
            <h2 style="color: white; margin: 0; font-family: 'Montserrat', sans-serif; font-size: 1.5rem;">ALERTAS DE STOCK <span class="neon-text" style="--accent-color: #ff4757; text-shadow: 0 0 10px rgba(255,71,87,0.5);">CRÍTICO</span></h2>
        </div>

        <?php if (empty($productosBajoStock)): ?>
            <div style="text-align: center; padding: 20px; color: var(--accent-color); font-weight: bold;">
                <i class="fas fa-check-circle"></i> ¡Excelente! No hay productos con bajo stock en este momento (todos superiores a 5 unidades).
            </div>
        <?php else: ?>
            <p style="color: #bbb; margin-bottom: 20px;">Los siguientes artículos tienen existencias iguales o inferiores a 5 unidades en bodega. Deben ser reabastecidos pronto.</p>
            
            <div class="table-responsive-gamer">
                <table class="table-gamer" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th>PRODUCTO ID</th>
                            <th>NOMBRE DEL ARTÍCULO</th>
                            <th>PLATAFORMA</th>
                            <th>PRECIO UNITARIO</th>
                            <th style="text-align: center;">STOCK EN EXISTENCIA</th>
                            <th style="text-align: center;">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productosBajoStock as $prod): ?>
                            <tr style="background: rgba(255, 71, 87, 0.05);">
                                <td class="bold-text">#<?= $prod['id_producto'] ?></td>
                                <td class="bold-text" style="color: white;"><?= htmlspecialchars($prod['nombre']) ?></td>
                                <td><?= htmlspecialchars($prod['plataforma_nombre']) ?></td>
                                <td>$<?= number_format($prod['precio'], 2) ?></td>
                                <td style="text-align: center; font-weight: bold; color: #ff4757; font-size: 1.1rem;">
                                    <i class="fas fa-exclamation-circle"></i> <?= $prod['stock'] ?> pzas.
                                </td>
                                <td style="text-align: center;">
                                    <a href="<?= BASE_URL ?>/admin/productos/editar/<?= $prod['id_producto'] ?>" class="btn btn-secondary btn-small" style="background: rgba(30,144,255,0.1); border-color: var(--primary-color);">
                                        <i class="fas fa-plus"></i> Surtir Stock
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- Cerrar admin-content y admin-layout divs abiertos por sidebar -->
</div>
</div>
