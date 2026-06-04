<?php
/**
 * Vista de Gestión de Pedidos - pedidos.php
 */$estado = isset($_GET['estado']) ? sanitizeInput($_GET['estado']) : '';
$buscar = isset($_GET['buscar']) ? trim(strip_tags($_GET['buscar'])) : '';
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
?>
<div class="admin-orders-wrapper">
    <div class="admin-section-header" style="margin-bottom: 30px;">
        <h1 style="color: white; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; margin: 0;">GESTIÓN DE <span class="neon-text">PEDIDOS</span></h1>
        <p style="color: #aaa; margin: 5px 0 0 0;">Supervisa las compras consolidadas de tus clientes y actualiza su estado de despacho.</p>
    </div>

    <!-- Panel de Filtros de Búsqueda -->
    <section class="filter-panel" style="margin-bottom: 25px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);">
        <form action="<?= BASE_URL ?>/admin/pedidos" method="GET" class="filter-form" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end; width: 100%;">
            <?php if (!empty($estado)): ?>
                <input type="hidden" name="estado" value="<?= htmlspecialchars($estado) ?>">
            <?php endif; ?>
            <!-- Buscador -->
            <div class="filter-group search-group" style="flex: 1; min-width: 250px;">
                <label for="buscar-input" style="color: white; font-weight: bold; font-size: 0.85rem; display: block; margin-bottom: 8px;"><i class="fas fa-search"></i> Buscar Pedido por Cliente</label>
                <input type="text" name="buscar" id="buscar-input" placeholder="Buscar por nombre del cliente..." value="<?= htmlspecialchars($buscar) ?>" autocomplete="off" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 4px; color: white;">
            </div>

            <!-- Acciones -->
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-weight: bold;"><i class="fas fa-search"></i> Buscar</button>
                <?php if (!empty($buscar) || !empty($estado)): ?>
                    <a href="<?= BASE_URL ?>/admin/pedidos" class="btn btn-secondary" style="padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center;"><i class="fas fa-times" style="margin-right: 5px;"></i> Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <!-- Barra de Filtros de Estado -->
    <section class="admin-filters-bar" style="background: var(--card-bg); border: 1px solid #333; border-radius: 8px; padding: 15px; margin-bottom: 30px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <span style="color: #888; font-weight: bold; font-size: 0.9rem; margin-right: 10px;"><i class="fas fa-filter"></i> FILTRAR ESTADO:</span>
        
        <a href="<?= BASE_URL ?>/admin/pedidos<?= !empty($buscar) ? '?buscar=' . urlencode($buscar) : '' ?>" class="btn btn-secondary btn-small <?= empty($estado) ? 'active' : '' ?>" style="background: <?= empty($estado) ? 'var(--primary-color)' : 'transparent' ?>; border-color: <?= empty($estado) ? 'var(--primary-color)' : '#444' ?>; color: white;">
            Todos
        </a>
        
        <?php foreach (['Pendiente', 'Pagado', 'Enviado', 'Entregado', 'Cancelado'] as $est): ?>
            <a href="<?= BASE_URL ?>/admin/pedidos?estado=<?= $est ?><?= !empty($buscar) ? '&buscar=' . urlencode($buscar) : '' ?>" class="btn btn-secondary btn-small <?= ($estado === $est) ? 'active' : '' ?>" style="background: <?= ($estado === $est) ? 'var(--primary-color)' : 'transparent' ?>; border-color: <?= ($estado === $est) ? 'var(--primary-color)' : '#444' ?>; color: white;">
                <?= $est ?>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- Tabla General de Pedidos -->
    <div class="table-responsive-gamer">
        <table class="table-gamer">
            <thead>
                <tr>
                    <th>PEDIDO ID</th>
                    <th>FECHA COMPRA</th>
                    <th>CLIENTE</th>
                    <th>MÉTODO DE PAGO</th>
                    <th>TOTAL</th>
                    <th>ESTADO ACTUAL</th>
                    <th style="text-align: center; width: 180px;">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pedidos)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 40px; color: #888; font-weight: bold;">
                            No se encontraron pedidos con los filtros seleccionados.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pedidos as $ped): ?>
                        <tr>
                            <td class="bold-text">#<?= $ped['id_pedido'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($ped['fecha_pedido'])) ?></td>
                            <td class="bold-text" style="color: white;"><?= htmlspecialchars($ped['usuario_nombre'] . ' ' . $ped['usuario_apellido']) ?></td>
                            <td><?= htmlspecialchars($ped['metodo_pago_nombre']) ?></td>
                            <td class="neon-green-text bold-text">$<?= number_format($ped['total'], 2) ?></td>
                            <td>
                                <?php
                                $estadoVal = $ped['estado'];
                                $badgeClass = '';
                                switch ($estadoVal) {
                                    case 'Pendiente': $badgeClass = 'badge-pendiente'; break;
                                    case 'Pagado':    $badgeClass = 'badge-pagado'; break;
                                    case 'Enviado':   $badgeClass = 'badge-enviado'; break;
                                    case 'Entregado': $badgeClass = 'badge-entregado'; break;
                                    case 'Cancelado': $badgeClass = 'badge-cancelado'; break;
                                }
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= $estadoVal ?></span>
                            </td>
                            <td style="text-align: center;">
                                <a href="<?= BASE_URL ?>/admin/pedidos/detalle/<?= $ped['id_pedido'] ?>?page=<?= $page ?>&buscar=<?= urlencode($buscar) ?>&estado=<?= urlencode($estado) ?>" class="btn btn-secondary btn-small" style="padding: 8px 15px;">
                                    <i class="fas fa-cogs"></i> Gestionar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación Administrativa -->
    <?php if (isset($totalPages) && $totalPages > 1): ?>
        <div class="pagination-container" style="margin-top: 30px; display: flex; justify-content: center; align-items: center; gap: 15px;">
            <a href="<?= BASE_URL ?>/admin/pedidos?page=<?= max(1, $page - 1) ?>&buscar=<?= urlencode($buscar) ?>&estado=<?= urlencode($estado) ?>" class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; min-width: 120px; text-decoration: none; <?= ($page <= 1) ? 'pointer-events: none; opacity: 0.5;' : '' ?>">
                <i class="fas fa-chevron-left"></i> Anterior
            </a>
            <span style="color: white; font-weight: bold; font-family: 'Montserrat', sans-serif; font-size: 1rem;">
                Página <?= $page ?> de <?= $totalPages ?>
            </span>
            <a href="<?= BASE_URL ?>/admin/pedidos?page=<?= min($totalPages, $page + 1) ?>&buscar=<?= urlencode($buscar) ?>&estado=<?= urlencode($estado) ?>" class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; min-width: 120px; text-decoration: none; <?= ($page >= $totalPages) ? 'pointer-events: none; opacity: 0.5;' : '' ?>">
                Siguiente <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Cerrar admin-content y admin-layout divs abiertos por sidebar -->
</div>
</div>
