<?php
/**
 * Vista de Detalle de Producto - detalle.php
 */
// Registrar script de validación/interacción si es necesario (el formulario de cantidad usa validación en cliente)
$scripts = ['validaciones.js'];
?>
<main class="product-detail-wrapper container">
    <div class="back-link">
        <a href="<?= BASE_URL ?>/catalogo" onclick="if (document.referrer && document.referrer.indexOf('/catalogo') !== -1) { event.preventDefault(); history.back(); }"><i class="fas fa-chevron-left"></i> Volver al Catálogo</a>
    </div>

    <div class="detail-grid">
        <!-- Panel Izquierdo: Galería de Imágenes -->
        <section class="detail-gallery">
            <div class="main-image-viewport">
                <img src="<?= obtenerUrlImagen($producto['imagen_principal']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>" id="gallery-main-img">
            </div>

            <!-- Miniaturas (si hay más de una imagen) -->
            <?php if (count($imagenes) > 1): ?>
                <div class="gallery-thumbnails">
                    <?php foreach ($imagenes as $img): ?>
                        <div class="thumb-card <?= $img['principal'] ? 'active' : '' ?>" onclick="changeMainImage('<?= obtenerUrlImagen($img['nombre_archivo']) ?>', this)">
                            <img src="<?= obtenerUrlImagen($img['nombre_archivo']) ?>" alt="Miniatura">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Panel Derecho: Información Técnica y Acción de Compra -->
        <section class="detail-info">
            <div class="detail-meta">
                <span class="meta-tag badge-category"><?= htmlspecialchars($producto['categoria_nombre']) ?></span>
                <span class="meta-tag badge-platform"><?= htmlspecialchars($producto['plataforma_nombre']) ?></span>
            </div>

            <h1 class="product-title-detail"><?= htmlspecialchars($producto['nombre']) ?></h1>
            <p class="product-price-detail">$<?= number_format($producto['precio'], 2) ?> MXN</p>
            
            <div class="product-stock-status-detail">
                <?php if ($producto['stock'] > 0): ?>
                    <span class="stock-badge-large in-stock"><i class="fas fa-check-circle"></i> En Existencia (Stock: <?= $producto['stock'] ?> unidades)</span>
                <?php else: ?>
                    <span class="stock-badge-large out-of-stock"><i class="fas fa-times-circle"></i> Agotado Temporalmente</span>
                <?php endif; ?>
            </div>

            <div class="product-description-detail">
                <h3>DESCRIPCIÓN</h3>
                <p><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
            </div>

            <!-- Formulario de Compra -->
            <div class="purchase-box">
                <?php if ($producto['stock'] > 0): ?>
                    <?php if (isset($_SESSION['autenticado'])): ?>
                        <form action="<?= BASE_URL ?>/carrito/agregar" method="POST" class="purchase-form" id="detail-purchase-form">
                            <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">
                            
                            <div class="quantity-selector-group">
                                <label for="cantidad-input">Cantidad:</label>
                                <div class="quantity-input-wrapper">
                                    <button type="button" class="qty-btn qty-minus" onclick="adjustQty(-1)">&minus;</button>
                                    <input type="number" name="cantidad" id="cantidad-input" value="1" min="1" max="<?= $producto['stock'] ?>" readonly>
                                    <button type="button" class="qty-btn qty-plus" onclick="adjustQty(1)">&plus;</button>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-large btn-block" style="margin-top: 15px;">
                                <i class="fas fa-shopping-cart"></i> AGREGAR AL CARRITO
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="auth-required-box">
                            <p><i class="fas fa-info-circle"></i> Inicia sesión para poder adquirir este artículo y añadirlo a tu carrito.</p>
                            <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-block">INICIAR SESIÓN</a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <button class="btn btn-disabled btn-large btn-block" disabled>
                        <i class="fas fa-ban"></i> SIN STOCK DISPONIBLE
                    </button>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<script>
    /**
     * Ajusta el valor del input de cantidad controlando límites de stock en el DOM.
     */
    function adjustQty(amount) {
        const input = document.getElementById('cantidad-input');
        if (!input) return;
        
        let val = parseInt(input.value) + amount;
        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 1;
        
        if (val < min) val = min;
        if (val > max) val = max;
        
        input.value = val;
    }

    /**
     * Cambia la imagen principal de la galería al pulsar en las miniaturas.
     */
    function changeMainImage(url, thumbElement) {
        document.getElementById('gallery-main-img').src = url;
        
        // Quitar la clase activa de todos los thumbs y asignarla al clickeado
        document.querySelectorAll('.thumb-card').forEach(card => {
            card.classList.remove('active');
        });
        thumbElement.classList.add('active');
    }
</script>
