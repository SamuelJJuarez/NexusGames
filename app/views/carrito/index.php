<?php
/**
 * Vista de Carrito de Compras - index.php
 */
// Cargar script de carrito para recálculos en DOM dinámicos con AJAX
$scripts = ['carrito.js'];

// Cargar catálogo de métodos de pago para checkout rápido en esta misma vista
$metodoPagoModel = new MetodoPago();
$metodosPago = $metodoPagoModel->obtenerTodos();
?>
<main class="cart-wrapper container">
    <div class="cart-header">
        <h1>MI <span class="neon-text">CARRITO</span> DE COMPRAS</h1>
        <p>Revisa tus artículos, selecciona un método de pago y consolida tu compra gamer.</p>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-cart-box" style="text-align: center; padding: 60px 20px; background: var(--card-bg); border-radius: 12px; border: 1px dashed #444;">
            <i class="fas fa-shopping-cart" style="font-size: 4rem; color: var(--primary-color); margin-bottom: 20px;"></i>
            <h2>Tu carrito está vacío</h2>
            <p style="color: #aaa; margin-bottom: 25px;">Parece que aún no has agregado ningún artículo a tu inventario.</p>
            <a href="<?= BASE_URL ?>/catalogo" class="btn btn-primary btn-large">IR AL CATÁLOGO</a>
        </div>
    <?php else: ?>
        <div class="cart-grid">
            <!-- Listado de Artículos -->
            <section class="cart-items-panel">
                <?php foreach ($items as $item): ?>
                    <article class="cart-item-card" data-producto-id="<?= $item['id_producto'] ?>">
                        <!-- Foto -->
                        <div class="cart-item-img-container">
                            <img src="<?= obtenerUrlImagen($item['imagen_principal']) ?>" alt="<?= htmlspecialchars($item['nombre']) ?>" class="cart-item-img">
                        </div>

                        <!-- Detalles -->
                        <div class="cart-item-details">
                            <h3><?= htmlspecialchars($item['nombre']) ?></h3>
                            <p class="unit-price">Precio Unitario: <span>$<?= number_format($item['precio'], 2) ?> MXN</span></p>
                            
                            <!-- Eliminación -->
                            <form action="<?= BASE_URL ?>/carrito/eliminar" method="POST" class="remove-item-form">
                                <input type="hidden" name="id_producto" value="<?= $item['id_producto'] ?>">
                                <button type="submit" class="btn-remove-link"><i class="fas fa-trash-alt"></i> Quitar del Inventario</button>
                            </form>
                        </div>

                        <!-- Cantidad (con formulario tradicional y enlace interactivo JS) -->
                        <div class="cart-item-quantity">
                            <form action="<?= BASE_URL ?>/carrito/actualizar" method="POST" class="update-qty-form">
                                <input type="hidden" name="id_producto" value="<?= $item['id_producto'] ?>">
                                <label style="font-size: 0.8rem; color: #888; display: block; margin-bottom: 5px;">Cantidad</label>
                                <div class="cart-qty-wrapper">
                                    <button type="button" class="cart-qty-btn" onclick="adjustCartQty(<?= $item['id_producto'] ?>, -1)">&minus;</button>
                                    <input type="number" name="cantidad" id="qty-input-<?= $item['id_producto'] ?>" class="cart-qty-input" value="<?= $item['cantidad'] ?>" min="1" max="<?= $item['stock'] ?>" readonly>
                                    <button type="button" class="cart-qty-btn" onclick="adjustCartQty(<?= $item['id_producto'] ?>, 1)">&plus;</button>
                                </div>
                                <noscript>
                                    <button type="submit" class="btn btn-secondary btn-small" style="margin-top: 5px; font-size: 0.7rem; padding: 4px 8px;">Actualizar</button>
                                </noscript>
                            </form>
                        </div>

                        <!-- Subtotal -->
                        <div class="cart-item-subtotal">
                            <label style="font-size: 0.8rem; color: #888; display: block; margin-bottom: 5px;">Subtotal</label>
                            <p class="subtotal-val">$<?= number_format($item['subtotal'], 2) ?> MXN</p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>

            <!-- Resumen y Panel de Checkout -->
            <section class="cart-summary-panel">
                <div class="summary-card">
                    <h3>RESUMEN DE COMPRA</h3>
                    
                    <div class="summary-row">
                        <span>Subtotal Productos</span>
                        <span id="summary-subtotal">$<?= number_format($total, 2) ?> MXN</span>
                    </div>
                    <div class="summary-row">
                        <span>Cargos de Envío</span>
                        <span class="neon-green" style="font-weight: bold;">¡GRATIS!</span>
                    </div>
                    <hr style="border-color: #444; margin: 15px 0;">
                    <div class="summary-row total-row">
                        <span>TOTAL</span>
                        <span id="summary-total">$<?= number_format($total, 2) ?> MXN</span>
                    </div>

                    <!-- Formulario de Checkout Consolidado -->
                    <form action="<?= BASE_URL ?>/pedidos/confirmar" method="POST" class="checkout-payment-form" style="margin-top: 25px;">
                        <div class="form-group">
                            <label for="metodo_pago" style="color: var(--primary-color); font-weight: bold; margin-bottom: 8px; display: block;">
                                <i class="fas fa-wallet"></i> MÉTODO DE PAGO SIMULADO:
                            </label>
                            <select name="id_metodo_pago" id="metodo_pago" required class="select-gamer">
                                <option value="">-- Selecciona una Forma de Pago --</option>
                                <?php foreach ($metodosPago as $mp): ?>
                                    <option value="<?= $mp['id_metodo_pago'] ?>"><?= htmlspecialchars($mp['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large btn-block" style="margin-top: 20px; font-weight: bold; font-size: 1.1rem; letter-spacing: 1px;">
                            <i class="fas fa-credit-card"></i> CONFIRMAR PEDIDO
                        </button>
                    </form>
                </div>
            </section>
        </div>
    <?php endif; ?>
</main>
