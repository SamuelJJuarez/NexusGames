<?php
/**
 * Vista de Catálogo - index.php
 */
// Registrar script de catálogo para búsquedas y filtros dinámicos con AJAX
$scripts = ['catalogo.js'];
?>
<main class="catalog-wrapper container">
    <div class="catalog-header">
        <h1>NUESTRO <span class="neon-text">CATÁLOGO</span></h1>
        <p>Encuentra tus videojuegos favoritos, equipamiento pro y consolas al mejor precio.</p>
    </div>

    <!-- Panel de Filtros y Búsqueda -->
    <section class="filter-panel">
        <form action="<?= BASE_URL ?>/catalogo" method="GET" class="filter-form" id="catalog-filter-form">
            <!-- Buscador en tiempo real -->
            <div class="filter-group search-group">
                <label for="buscar-input"><i class="fas fa-search"></i> Buscar</label>
                <input type="text" name="buscar" id="buscar-input" placeholder="Buscar por título o descripción..." value="<?= htmlspecialchars($filtros['buscar']) ?>" autocomplete="off">
            </div>

            <!-- Selector de Categorías -->
            <div class="filter-group">
                <label for="categoria-select"><i class="fas fa-tags"></i> Categoría</label>
                <select name="categoria" id="categoria-select">
                    <option value="">Todas las Categorías</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['id_categoria'] ?>" <?= ($filtros['categoria'] == $cat['id_categoria']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Selector de Plataformas -->
            <div class="filter-group">
                <label for="plataforma-select"><i class="fas fa-gamepad"></i> Plataforma</label>
                <select name="plataforma" id="plataforma-select">
                    <option value="">Todas las Plataformas</option>
                    <?php foreach ($plataformas as $plat): ?>
                        <option value="<?= $plat['id_plataforma'] ?>" <?= ($filtros['plataforma'] == $plat['id_plataforma']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($plat['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Ordenamiento -->
            <div class="filter-group">
                <label for="orden-select"><i class="fas fa-sort-amount-down"></i> Ordenar por</label>
                <select name="orden" id="orden-select">
                    <option value="" <?= ($filtros['orden'] == '') ? 'selected' : '' ?>>Más Recientes</option>
                    <option value="precio_asc" <?= ($filtros['orden'] == 'precio_asc') ? 'selected' : '' ?>>Precio: Menor a Mayor</option>
                    <option value="precio_desc" <?= ($filtros['orden'] == 'precio_desc') ? 'selected' : '' ?>>Precio: Mayor a Menor</option>
                    <option value="nombre_asc" <?= ($filtros['orden'] == 'nombre_asc') ? 'selected' : '' ?>>Nombre: A - Z</option>
                    <option value="nombre_desc" <?= ($filtros['orden'] == 'nombre_desc') ? 'selected' : '' ?>>Nombre: Z - A</option>
                </select>
            </div>

            <!-- Botón Limpiar Filtros -->
            <?php 
            $mostrarLimpiar = (!empty($filtros['buscar']) || !empty($filtros['categoria']) || !empty($filtros['plataforma']) || !empty($filtros['orden']));
            ?>
            <div class="filter-group reset-group" id="btn-limpiar-container" style="align-self: flex-end; min-width: 120px; display: <?= $mostrarLimpiar ? 'flex' : 'none' ?>;">
                <button type="button" id="btn-limpiar-filtros" class="btn btn-secondary" style="height: 42px; display: inline-flex; align-items: center; justify-content: center; width: 100%; border: 1px solid #555; background: transparent; color: white;">
                    <i class="fas fa-times" style="margin-right: 5px;"></i> Limpiar
                </button>
            </div>
        </form>
    </section>

    <!-- Indicador de Carga / AJAX -->
    <div id="catalog-loader" style="display: none; text-align: center; padding: 40px;">
        <i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: var(--primary-color);"></i>
        <p style="margin-top: 15px; color: #888;">Cargando catálogo...</p>
    </div>

    <!-- Contenedor del listado de productos -->
    <section class="catalog-products-container">
        <?php if (empty($productos)): ?>
            <div class="no-items-message" id="no-products-msg" style="text-align: center; padding: 60px 20px; color: #888; background: var(--card-bg); border-radius: 12px; border: 1px dashed #444;">
                <i class="fas fa-sad-tear" style="font-size: 4rem; margin-bottom: 20px; color: var(--primary-color);"></i>
                <h2>No se encontraron resultados</h2>
                <p>Intenta cambiar los filtros de búsqueda o categoría para encontrar lo que buscas.</p>
            </div>
        <?php else: ?>
            <div class="products-grid" id="catalog-products-grid">
                <?php foreach ($productos as $prod): ?>
                    <article class="product-card" data-id="<?= $prod['id_producto'] ?>">
                        <!-- Imagen -->
                        <div class="product-image-container">
                            <img src="<?= obtenerUrlImagen($prod['imagen_principal']) ?>" alt="<?= htmlspecialchars($prod['nombre']) ?>" class="product-img" loading="lazy">
                            
                            <span class="product-platform"><?= htmlspecialchars($prod['plataforma_nombre']) ?></span>
                        </div>

                        <!-- Detalle -->
                        <div class="product-body">
                            <span class="product-cat-tag" style="font-size: 0.75rem; color: var(--primary-color); font-weight: bold; text-transform: uppercase;"><?= htmlspecialchars($prod['categoria_nombre']) ?></span>
                            <h3 class="product-title" style="margin-top: 5px;"><?= htmlspecialchars($prod['nombre']) ?></h3>
                            <p class="product-price">$<?= number_format($prod['precio'], 2) ?> MXN</p>
                            
                            <!-- Stock -->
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
                                    <!-- Botón interactivo AJAX (se previene submit en JS si se carga exitosamente) -->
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

            <!-- Paginación -->
            <div class="pagination-container" id="catalog-pagination" style="margin-top: 40px; display: <?= (isset($totalPages) && $totalPages > 1) ? 'flex' : 'none' ?>; justify-content: center; align-items: center; gap: 15px;">
                <button id="btn-prev-page" class="btn btn-secondary" <?= (isset($page) && $page <= 1) ? 'disabled' : '' ?> style="padding: 10px 20px; font-weight: bold; min-width: 120px;">
                    <i class="fas fa-chevron-left"></i> Anterior
                </button>
                <span id="page-indicator" style="color: white; font-weight: bold; font-family: var(--font-titles); font-size: 1rem; text-shadow: 0 0 10px rgba(255, 255, 255, 0.1);">
                    Página <span id="current-page"><?= isset($page) ? $page : 1 ?></span> de <span id="total-pages"><?= isset($totalPages) ? $totalPages : 1 ?></span>
                </span>
                <button id="btn-next-page" class="btn btn-secondary" <?= (isset($page) && isset($totalPages) && $page >= $totalPages) ? 'disabled' : '' ?> style="padding: 10px 20px; font-weight: bold; min-width: 120px;">
                    Siguiente <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        <?php endif; ?>
    </section>
</main>
