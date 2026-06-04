<?php
/**
 * Vista de Gestión de Productos - productos.php
 */
$scripts = ['admin.js'];
?>
<div class="admin-products-wrapper">
    <div class="admin-section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
        <div>
            <h1 style="color: white; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; margin: 0;">GESTIÓN DE <span class="neon-text">PRODUCTOS</span></h1>
            <p style="color: #aaa; margin: 5px 0 0 0;">Crea, edita, desactiva o abastece productos de tu inventario gamer.</p>
        </div>
        <a href="<?= BASE_URL ?>/admin/productos/nuevo" class="btn btn-primary" style="padding: 12px 24px; font-weight: bold; letter-spacing: 0.5px;">
            <i class="fas fa-plus"></i> AGREGAR NUEVO ARTÍCULO
        </a>
    </div>

    <!-- Panel de Filtros de Administración -->
    <section class="filter-panel" style="margin-bottom: 25px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);">
        <form action="<?= BASE_URL ?>/admin/productos" method="GET" class="filter-form" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <!-- Buscador -->
            <div class="filter-group search-group" style="flex: 1; min-width: 250px;">
                <label for="buscar-input" style="color: white; font-weight: bold; font-size: 0.85rem; display: block; margin-bottom: 8px;"><i class="fas fa-search"></i> Buscar</label>
                <input type="text" name="buscar" id="buscar-input" placeholder="Buscar por nombre del artículo..." value="<?= htmlspecialchars($filtros['buscar']) ?>" autocomplete="off" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 4px; color: white;">
            </div>

            <!-- Selector de Plataformas -->
            <div class="filter-group" style="width: 200px;">
                <label for="plataforma-select" style="color: white; font-weight: bold; font-size: 0.85rem; display: block; margin-bottom: 8px;"><i class="fas fa-gamepad"></i> Plataforma</label>
                <select name="plataforma" id="plataforma-select" onchange="this.form.submit()" style="width: 100%; padding: 10px; background: #0c0c0e; border: 1px solid var(--border-color); border-radius: 4px; color: white; cursor: pointer;">
                    <option value="">Todas las plataformas</option>
                    <?php foreach ($plataformas as $plat): ?>
                        <option value="<?= $plat['id_plataforma'] ?>" <?= ($filtros['plataforma'] == $plat['id_plataforma']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($plat['nombre']) ?>
                        </option>
                   <?php endforeach; ?>
                </select>
            </div>

            <!-- Acciones -->
            <div style="display: flex; gap: 10px;">
                <?php if (!empty($filtros['buscar']) || !empty($filtros['plataforma'])): ?>
                    <a href="<?= BASE_URL ?>/admin/productos" class="btn btn-secondary" style="padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center;"><i class="fas fa-times" style="margin-right: 5px;"></i> Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <!-- Tabla General de Productos -->
    <div class="table-responsive-gamer">
        <table class="table-gamer">
            <thead>
                <tr>
                    <th style="width: 70px;">MINIATURA</th>
                    <th>ID</th>
                    <th>NOMBRE DEL ARTÍCULO</th>
                    <th>CATEGORÍA</th>
                    <th>PLATAFORMA</th>
                    <th>PRECIO UNITARIO</th>
                    <th style="text-align: center;">STOCK</th>
                    <th style="text-align: center;">ESTADO</th>
                    <th style="text-align: center; width: 220px;">ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $prod): ?>
                    <tr class="<?= !$prod['activo'] ? 'row-inactive' : '' ?>" style="<?= !$prod['activo'] ? 'opacity: 0.6; background: rgba(0,0,0,0.2);' : '' ?>">
                        <td>
                            <div style="width: 50px; height: 50px; border-radius: 4px; overflow: hidden; background: #1a1a1a; display: flex; align-items: center; justify-content: center; border: 1px solid #333;">
                                <img src="<?= obtenerUrlImagen($prod['imagen_principal']) ?>" alt="Miniatura" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                            </div>
                        </td>
                        <td class="bold-text">#<?= $prod['id_producto'] ?></td>
                        <td class="bold-text" style="color: white;"><?= htmlspecialchars($prod['nombre']) ?></td>
                        <td><?= htmlspecialchars($prod['categoria_nombre']) ?></td>
                        <td><?= htmlspecialchars($prod['plataforma_nombre']) ?></td>
                        <td class="neon-green-text bold-text">$<?= number_format($prod['precio'], 2) ?></td>
                        <td style="text-align: center; font-weight: bold; color: <?= $prod['stock'] <= 5 ? '#ff4757' : 'white' ?>;">
                            <?= $prod['stock'] ?> pzas.
                        </td>
                        <td style="text-align: center;">
                            <?php if ($prod['activo']): ?>
                                <span class="badge badge-pagado" style="font-size: 0.75rem;"><i class="fas fa-check"></i> Activo</span>
                            <?php else: ?>
                                <span class="badge badge-cancelado" style="font-size: 0.75rem;"><i class="fas fa-ban"></i> Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <!-- Editar -->
                                <a href="<?= BASE_URL ?>/admin/productos/editar/<?= $prod['id_producto'] ?>?page=<?= $page ?>&buscar=<?= urlencode($filtros['buscar']) ?>&plataforma=<?= $filtros['plataforma'] ?>" class="btn btn-secondary btn-small" title="Editar Producto" style="padding: 8px 12px; font-size: 0.8rem;">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                
                                <!-- Desactivar (solo si está activo) -->
                                <?php if ($prod['activo']): ?>
                                    <form id="form-desactivar-<?= $prod['id_producto'] ?>" action="<?= BASE_URL ?>/admin/productos/eliminar/<?= $prod['id_producto'] ?>?page=<?= $page ?>&buscar=<?= urlencode($filtros['buscar']) ?>&plataforma=<?= $filtros['plataforma'] ?>" method="POST" style="margin: 0; display: inline;">
                                        <button type="button" class="btn btn-danger btn-small btn-desactivar" data-nombre="<?= htmlspecialchars($prod['nombre']) ?>" data-form-id="form-desactivar-<?= $prod['id_producto'] ?>" style="padding: 8px 12px; font-size: 0.8rem; background: #ff4757; border-color: #ff4757; color: white;">
                                            <i class="fas fa-eye-slash"></i> Desactivar
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación Administrativa -->
    <?php if (isset($totalPages) && $totalPages > 1): ?>
        <div class="pagination-container" style="margin-top: 30px; display: flex; justify-content: center; align-items: center; gap: 15px;">
            <a href="<?= BASE_URL ?>/admin/productos?page=<?= max(1, $page - 1) ?>&buscar=<?= urlencode($filtros['buscar']) ?>&plataforma=<?= $filtros['plataforma'] ?>" class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; min-width: 120px; text-decoration: none; <?= ($page <= 1) ? 'pointer-events: none; opacity: 0.5;' : '' ?>">
                <i class="fas fa-chevron-left"></i> Anterior
            </a>
            <span style="color: white; font-weight: bold; font-family: 'Montserrat', sans-serif; font-size: 1rem;">
                Página <?= $page ?> de <?= $totalPages ?>
            </span>
            <a href="<?= BASE_URL ?>/admin/productos?page=<?= min($totalPages, $page + 1) ?>&buscar=<?= urlencode($filtros['buscar']) ?>&plataforma=<?= $filtros['plataforma'] ?>" class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; min-width: 120px; text-decoration: none; <?= ($page >= $totalPages) ? 'pointer-events: none; opacity: 0.5;' : '' ?>">
                Siguiente <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    <?php endif; ?>

    <!-- Modal de Confirmación Gamer -->
    <div id="confirm-modal-overlay" class="gamer-modal-overlay">
        <div class="gamer-modal-box">
            <div class="gamer-modal-header">
                <h3><i class="fas fa-exclamation-triangle" style="color: var(--danger-color);"></i> CONFIRMACIÓN REQUERIDA</h3>
            </div>
            <div class="gamer-modal-body">
                ¿Está seguro de que desea desactivar el producto <strong id="modal-product-name"></strong> del catálogo?
                <p style="color: #ff4757; font-size: 0.85rem; margin-top: 10px; margin-bottom: 0;">
                    <i class="fas fa-info-circle"></i> Esta acción ocultará temporalmente el artículo de la vista de los clientes.
                </p>
            </div>
            <div class="gamer-modal-footer">
                <button type="button" id="modal-cancel-btn" class="btn btn-secondary">CANCELAR</button>
                <button type="button" id="modal-confirm-btn" class="btn btn-danger" style="background: #ff4757; border-color: #ff4757; color: white;">DESACTIVAR</button>
            </div>
        </div>
    </div>
</div>

<!-- Cerrar admin-content y admin-layout divs abiertos por sidebar -->
</div>
</div>
