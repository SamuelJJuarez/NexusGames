<?php
/**
 * Vista de Inicio - index.php
 */
?>
<!-- Banner Principal Gamer (Hero) -->
<section class="hero-banner">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">EQUIPA TU <span class="neon-text">INVENTARIO</span></h1>
        <p class="hero-subtitle">Los mejores videojuegos, consolas de última generación y accesorios profesionales al mejor precio del mercado.</p>
        <div class="hero-actions">
            <a href="<?= BASE_URL ?>/catalogo" class="btn btn-primary btn-large">
                <i class="fas fa-shopping-bag"></i> EXPLORAR CATÁLOGO
            </a>
            <?php if (!isset($_SESSION['autenticado'])): ?>
                <a href="<?= BASE_URL ?>/registro" class="btn btn-secondary btn-large">
                    <i class="fas fa-user-plus"></i> CREAR CUENTA
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Categorías Principales -->
<section class="home-section container">
    <div class="section-header">
        <h2>CATEGORÍAS <span class="accent-text">PRINCIPALES</span></h2>
        <p>Selecciona tu categoría favorita y descubre grandes ofertas</p>
    </div>

    <div class="categories-grid">
        <!-- Videojuegos -->
        <a href="<?= BASE_URL ?>/catalogo?categoria=1" class="category-card cat-games">
            <div class="category-overlay"></div>
            <div class="category-info">
                <i class="fas fa-gamepad category-icon"></i>
                <h3>VIDEOJUEGOS</h3>
                <span class="category-btn">Ver Catálogo <i class="fas fa-arrow-right"></i></span>
            </div>
        </a>

        <!-- Consolas -->
        <a href="<?= BASE_URL ?>/catalogo?categoria=2" class="category-card cat-consoles">
            <div class="category-overlay"></div>
            <div class="category-info">
                <i class="fas fa-tv category-icon"></i>
                <h3>CONSOLAS</h3>
                <span class="category-btn">Ver Catálogo <i class="fas fa-arrow-right"></i></span>
            </div>
        </a>

        <!-- Accesorios -->
        <a href="<?= BASE_URL ?>/catalogo?categoria=3" class="category-card cat-accessories">
            <div class="category-overlay"></div>
            <div class="category-info">
                <i class="fas fa-headphones category-icon"></i>
                <h3>ACCESORIOS</h3>
                <span class="category-btn">Ver Catálogo <i class="fas fa-arrow-right"></i></span>
            </div>
        </a>
    </div>
</section>

<!-- Productos Destacados -->
<section class="home-section bg-darker">
    <div class="container">
        <div class="section-header">
            <h2>ARTÍCULOS <span class="neon-green">DESTACADOS</span></h2>
            <p>Lo más nuevo y cotizado en nuestro catálogo disponible ahora mismo</p>
        </div>

        <?php if (empty($productosDestacados)): ?>
            <div class="no-items-message" style="text-align: center; padding: 40px; color: #888;">
                <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 15px; color: var(--primary-color);"></i>
                <p>Próximamente se añadirán artículos destacados. ¡Mantente al tanto!</p>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($productosDestacados as $prod): ?>
                    <article class="product-card">
                        <!-- Imagen principal -->
                        <div class="product-image-container">
                            <img src="<?= obtenerUrlImagen($prod['imagen_principal']) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" class="product-img" loading="lazy">
                            
                            <span class="product-platform"><?= htmlspecialchars($prod['plataforma_nombre']) ?></span>
                        </div>

                        <!-- Info del producto -->
                        <div class="product-body">
                            <h3 class="product-title"><?= htmlspecialchars($prod['nombre']) ?></h3>
                            <p class="product-price">$<?= number_format($prod['precio'], 2) ?> MXN</p>
                            
                            <!-- Disponibilidad de stock -->
                            <div class="product-stock-status">
                                <?php if ($prod['stock'] > 0): ?>
                                    <span class="stock-badge in-stock"><i class="fas fa-check"></i> Disponible (Stock: <?= $prod['stock'] ?>)</span>
                                <?php else: ?>
                                    <span class="stock-badge out-of-stock"><i class="fas fa-times"></i> Sin stock</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="product-actions">
                            <a href="<?= BASE_URL ?>/producto/<?= $prod['id_producto'] ?>" class="btn btn-secondary flex-grow-1" style="text-align: center;">
                                <i class="fas fa-eye"></i> Detalles
                            </a>
                            
                            <?php if ($prod['stock'] > 0): ?>
                                <?php if (isset($_SESSION['autenticado'])): ?>
                                    <form action="<?= BASE_URL ?>/carrito/agregar" method="POST" class="add-to-cart-form inline-form">
                                        <input type="hidden" name="id_producto" value="<?= $prod['id_producto'] ?>">
                                        <input type="hidden" name="cantidad" value="1">
                                        <button type="submit" class="btn btn-primary" title="Agregar al Carrito">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/login" class="btn btn-primary" title="Inicie sesión para comprar">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 50px;">
                <a href="<?= BASE_URL ?>/catalogo" class="btn btn-secondary btn-large">
                    Ver Todo el Catálogo <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Beneficios Nexus -->
<section class="home-section container">
    <div class="benefits-grid">
        <div class="benefit-card">
            <i class="fas fa-shipping-fast benefit-icon"></i>
            <h3>Envío Express</h3>
            <p>Recibe tus productos físicos a la velocidad de la luz en la puerta de tu hogar.</p>
        </div>
        <div class="benefit-card">
            <i class="fas fa-shield-alt benefit-icon"></i>
            <h3>Compra Segura</h3>
            <p>Tus transacciones y datos personales están protegidos con la máxima encriptación.</p>
        </div>
        <div class="benefit-card">
            <i class="fas fa-headset benefit-icon"></i>
            <h3>Soporte 24/7</h3>
            <p>Atención gamer especializada a cualquier hora para solucionar tus dudas.</p>
        </div>
    </div>
</section>
