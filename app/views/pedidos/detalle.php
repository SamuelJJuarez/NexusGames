<?php
/**
 * Vista de Detalle de Pedido del Cliente - detalle.php
 */
?>
<main class="order-detail-wrapper container">
    <div class="back-link">
        <a href="<?= BASE_URL ?>/pedidos/historial"><i class="fas fa-chevron-left"></i> Volver a Mis Pedidos</a>
    </div>

    <!-- Cabecera de Resumen de Pedido -->
    <div class="order-header-card">
        <div class="header-card-info">
            <h2>PEDIDO #<?= $pedido['id_pedido'] ?></h2>
            <p><i class="far fa-calendar-alt"></i> Fecha de Realización: <span><?= date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])) ?></span></p>
        </div>

        <div class="header-card-status">
            <?php
            $estado = $pedido['estado'];
            $badgeClass = '';
            switch ($estado) {
                case 'Pendiente': $badgeClass = 'badge-pendiente'; break;
                case 'Pagado':    $badgeClass = 'badge-pagado'; break;
                case 'Enviado':   $badgeClass = 'badge-enviado'; break;
                case 'Entregado': $badgeClass = 'badge-entregado'; break;
                case 'Cancelado': $badgeClass = 'badge-cancelado'; break;
            }
            ?>
            <span style="font-size: 0.8rem; color: #888; display: block; text-align: right; margin-bottom: 5px;">ESTADO</span>
            <span class="badge badge-large <?= $badgeClass ?>"><?= $estado ?></span>
        </div>
    </div>

    <div class="order-detail-grid">
        <!-- Desglose de Artículos Comprados -->
        <section class="order-items-panel">
            <h3>ARTÍCULOS ADQUIRIDOS</h3>
            <hr style="border-color: #333; margin-bottom: 20px;">
            
            <div class="order-items-list">
                <?php foreach ($articulos as $art): ?>
                    <article class="order-item-card-row">
                        <!-- Imagen -->
                        <div class="item-img-container">
                            <img src="<?= obtenerUrlImagen($art['imagen_principal']) ?>" alt="<?= htmlspecialchars($art['producto_nombre']) ?>">
                        </div>

                        <!-- Detalles -->
                        <div class="item-info">
                            <h4><?= htmlspecialchars($art['producto_nombre']) ?></h4>
                            <span class="platform-label"><?= htmlspecialchars($art['plataforma_nombre']) ?></span>
                        </div>

                        <!-- Precio Unitario -->
                        <div class="item-pricing">
                            <span class="pricing-label">Precio Unitario</span>
                            <span class="pricing-val">$<?= number_format($art['precio_unitario'], 2) ?> MXN</span>
                        </div>

                        <!-- Cantidad -->
                        <div class="item-qty">
                            <span class="pricing-label">Cantidad</span>
                            <span class="pricing-val bold-text">x<?= $art['cantidad'] ?></span>
                        </div>

                        <!-- Subtotal -->
                        <div class="item-subtotal">
                            <span class="pricing-label">Subtotal</span>
                            <span class="pricing-val neon-green-text bold-text">$<?= number_format($art['subtotal'], 2) ?> MXN</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Información de Facturación y Pago -->
        <section class="order-billing-panel">
            <div class="billing-card">
                <h3>RESUMEN DE TRANSACCIÓN</h3>
                <hr style="border-color: #444; margin-bottom: 15px;">
                
                <div class="billing-details">
                    <div class="billing-row">
                        <label><i class="fas fa-user"></i> Cliente:</label>
                        <span><?= htmlspecialchars($pedido['usuario_nombre'] . ' ' . $pedido['usuario_apellido']) ?></span>
                    </div>
                    <div class="billing-row">
                        <label><i class="fas fa-envelope"></i> Correo:</label>
                        <span><?= htmlspecialchars($pedido['usuario_correo']) ?></span>
                    </div>
                    <div class="billing-row">
                        <label><i class="fas fa-phone"></i> Teléfono:</label>
                        <span><?= htmlspecialchars($pedido['usuario_telefono'] ? $pedido['usuario_telefono'] : 'No registrado') ?></span>
                    </div>
                    <hr style="border-color: #444; margin: 15px 0;">
                    <div class="billing-row">
                        <label><i class="fas fa-wallet"></i> Método Pago:</label>
                        <span><?= htmlspecialchars($pedido['metodo_pago_nombre']) ?></span>
                    </div>
                    <div class="billing-row">
                        <label><i class="fas fa-shipping-fast"></i> Costo Envío:</label>
                        <span class="neon-green">¡GRATIS!</span>
                    </div>
                    <hr style="border-color: #444; margin: 15px 0;">
                    <div class="billing-row total-row">
                        <label>TOTAL PAGADO:</label>
                        <span class="neon-green-text">$<?= number_format($pedido['total'], 2) ?> MXN</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
