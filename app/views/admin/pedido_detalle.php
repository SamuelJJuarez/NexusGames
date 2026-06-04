<?php
/**
 * Vista de Detalle y Gestión de Pedido (Administración) - pedido_detalle.php
 */
?>
<div class="admin-order-detail-wrapper">
    <div class="back-link" style="margin-bottom: 25px;">
        <a href="<?= BASE_URL ?>/admin/pedidos?page=<?= $prevPage ?><?= !empty($prevBuscar) ? '&buscar=' . urlencode($prevBuscar) : '' ?><?= !empty($prevEstado) ? '&estado=' . urlencode($prevEstado) : '' ?>" style="color: var(--primary-color); font-weight: bold; text-decoration: none;"><i class="fas fa-chevron-left"></i> Volver al Listado de Pedidos</a>
    </div>

    <!-- Cabecera Informativa -->
    <div class="order-header-card" style="background: var(--card-bg); border: 1px solid #333; border-radius: 12px; padding: 30px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
        <div>
            <h2 style="color: white; font-family: 'Montserrat', sans-serif; margin: 0; font-size: 1.8rem;">GESTIONAR PEDIDO #<?= $pedido['id_pedido'] ?></h2>
            <p style="color: #aaa; margin: 5px 0 0 0;"><i class="far fa-calendar-alt"></i> Compra realizada el: <span><?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?></span></p>
        </div>

        <!-- Formulario de Cambio de Estado Administrativo -->
        <div class="admin-status-control-box" style="background: #1a1a1a; padding: 15px 20px; border-radius: 8px; border: 1px solid #444; display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
            <form action="<?= BASE_URL ?>/admin/pedidos/estado/<?= $pedido['id_pedido'] ?>?page=<?= $prevPage ?><?= !empty($prevBuscar) ? '&buscar=' . urlencode($prevBuscar) : '' ?><?= !empty($prevEstado) ? '&estado=' . urlencode($prevEstado) : '' ?>" method="POST" style="margin: 0; display: inline-flex; align-items: center; gap: 10px;">
                <label for="status-select" style="color: var(--primary-color); font-weight: bold; font-size: 0.9rem;"><i class="fas fa-shipping-fast"></i> CAMBIAR ESTADO:</label>
                <select name="estado" id="status-select" class="select-gamer" style="margin: 0; padding: 6px 12px; width: 150px; height: 36px;">
                    <?php foreach (['Pendiente', 'Pagado', 'Enviado', 'Entregado', 'Cancelado'] as $est): ?>
                        <option value="<?= $est ?>" <?= ($pedido['estado'] === $est) ? 'selected' : '' ?>><?= $est ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary btn-small" style="height: 36px; padding: 0 15px; font-weight: bold; letter-spacing: 0.5px;">
                    ACTUALIZAR
                </button>
            </form>
        </div>
    </div>

    <div class="order-detail-grid" style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; flex-wrap: wrap;">
        <!-- Desglose de Artículos -->
        <section class="order-items-panel" style="background: var(--card-bg); border-radius: 12px; border: 1px solid #333; padding: 30px; height: fit-content;">
            <h3 style="color: white; font-family: 'Montserrat', sans-serif; margin: 0 0 20px 0; font-size: 1.3rem;">ARTÍCULOS EN ESTE PEDIDO</h3>
            <hr style="border-color: #333; margin-bottom: 25px;">

            <div class="order-items-list" style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($articulos as $art): ?>
                    <article class="order-item-card-row" style="display: flex; align-items: center; gap: 20px; background: #1a1a1a; padding: 15px; border-radius: 8px; border: 1px solid #333; flex-wrap: wrap;">
                        <!-- Imagen -->
                        <div class="item-img-container" style="width: 60px; height: 60px; border-radius: 4px; overflow: hidden; background: #111; display: flex; align-items: center; justify-content: center; border: 1px solid #444;">
                            <img src="<?= obtenerUrlImagen($art['imagen_principal']) ?>" alt="Producto" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                        </div>

                        <!-- Info -->
                        <div class="item-info" style="flex-grow: 1; min-width: 150px;">
                            <h4 style="color: white; margin: 0 0 5px 0; font-size: 1.05rem;"><?= htmlspecialchars($art['producto_nombre']) ?></h4>
                            <span class="platform-label" style="background: #2b2b2b; color: #ccc; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;"><?= htmlspecialchars($art['plataforma_nombre']) ?></span>
                        </div>

                        <!-- Detalles de precio, cantidad y subtotal -->
                        <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                            <div class="item-pricing">
                                <span class="pricing-label" style="display: block; color: #888; font-size: 0.75rem; text-transform: uppercase;">Unitario</span>
                                <span class="pricing-val" style="color: white; font-weight: bold; font-size: 0.95rem;">$<?= number_format($art['precio_unitario'], 2) ?></span>
                            </div>

                            <div class="item-qty">
                                <span class="pricing-label" style="display: block; color: #888; font-size: 0.75rem; text-transform: uppercase;">Cantidad</span>
                                <span class="pricing-val bold-text" style="color: white; font-weight: bold; font-size: 0.95rem;">x<?= $art['cantidad'] ?></span>
                            </div>

                            <div class="item-subtotal">
                                <span class="pricing-label" style="display: block; color: #888; font-size: 0.75rem; text-transform: uppercase;">Subtotal</span>
                                <span class="pricing-val neon-green-text bold-text" style="font-weight: bold; font-size: 1rem;">$<?= number_format($art['subtotal'], 2) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Datos del Cliente y Resumen -->
        <section class="order-billing-panel" style="display: flex; flex-direction: column; gap: 30px;">
            <div class="billing-card" style="background: var(--card-bg); border-radius: 12px; border: 1px solid #333; padding: 30px;">
                <h3 style="color: white; font-family: 'Montserrat', sans-serif; margin: 0 0 20px 0; font-size: 1.3rem;">DETALLE DEL CLIENTE</h3>
                <hr style="border-color: #333; margin-bottom: 20px;">
                
                <div class="billing-details" style="display: flex; flex-direction: column; gap: 15px;">
                    <div>
                        <span style="color: #888; font-size: 0.8rem; display: block; text-transform: uppercase; font-weight: bold; margin-bottom: 4px;">Nombre completo</span>
                        <p style="color: white; margin: 0; font-size: 1rem; font-weight: bold;"><i class="fas fa-user" style="color: var(--primary-color); margin-right: 8px;"></i> <?= htmlspecialchars($pedido['usuario_nombre'] . ' ' . $pedido['usuario_apellido']) ?></p>
                    </div>

                    <div>
                        <span style="color: #888; font-size: 0.8rem; display: block; text-transform: uppercase; font-weight: bold; margin-bottom: 4px;">Correo electrónico</span>
                        <p style="color: white; margin: 0; font-size: 1rem;"><i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 8px;"></i> <?= htmlspecialchars($pedido['usuario_correo']) ?></p>
                    </div>

                    <div>
                        <span style="color: #888; font-size: 0.8rem; display: block; text-transform: uppercase; font-weight: bold; margin-bottom: 4px;">Teléfono registrado</span>
                        <p style="color: white; margin: 0; font-size: 1rem;"><i class="fas fa-phone" style="color: var(--primary-color); margin-right: 8px;"></i> <?= htmlspecialchars($pedido['usuario_telefono'] ? $pedido['usuario_telefono'] : 'No registrado') ?></p>
                    </div>
                </div>
            </div>

            <!-- Resumen de Transacción -->
            <div class="billing-card" style="background: var(--card-bg); border-radius: 12px; border: 1px solid #333; padding: 30px;">
                <h3 style="color: white; font-family: 'Montserrat', sans-serif; margin: 0 0 20px 0; font-size: 1.3rem;">RESUMEN DE VENTA</h3>
                <hr style="border-color: #333; margin-bottom: 20px;">

                <div class="billing-details" style="display: flex; flex-direction: column; gap: 12px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #aaa;"><i class="fas fa-wallet" style="color: var(--primary-color); margin-right: 6px;"></i> Método Pago:</span>
                        <span style="color: white; font-weight: bold;"><?= htmlspecialchars($pedido['metodo_pago_nombre']) ?></span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: #aaa;"><i class="fas fa-truck-loading" style="color: var(--primary-color); margin-right: 6px;"></i> Envío:</span>
                        <span class="neon-green" style="font-weight: bold;">GRATIS</span>
                    </div>

                    <hr style="border-color: #444; margin: 10px 0;">

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: white; font-weight: bold; font-size: 1.1rem;">TOTAL COBRADO:</span>
                        <span class="neon-green-text" style="font-weight: bold; font-size: 1.4rem;">$<?= number_format($pedido['total'], 2) ?> MXN</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Cerrar admin-content y admin-layout divs abiertos por sidebar -->
</div>
</div>
