/**
 * Nexus Gaming - Interacción Dinámica de Catálogo (Búsqueda en Tiempo Real y Filtros con AJAX)
 */

document.addEventListener('DOMContentLoaded', () => {
    const filterForm = document.getElementById('catalog-filter-form');
    if (!filterForm) return;

    const buscarInput = document.getElementById('buscar-input');
    const categoriaSelect = document.getElementById('categoria-select');
    const plataformaSelect = document.getElementById('plataforma-select');
    const ordenSelect = document.getElementById('orden-select');
    const productsGrid = document.getElementById('catalog-products-grid');
    const loader = document.getElementById('catalog-loader');

    // Elementos de paginación
    const btnPrev = document.getElementById('btn-prev-page');
    const btnNext = document.getElementById('btn-next-page');
    const currentPageSpan = document.getElementById('current-page');
    const totalPagesSpan = document.getElementById('total-pages');
    const paginationContainer = document.getElementById('catalog-pagination');

    // Botón de limpiar filtros
    const btnLimpiar = document.getElementById('btn-limpiar-filtros');
    const limpiarContainer = document.getElementById('btn-limpiar-container');

    // Obtener filtros iniciales de la URL para inicializar currentPage
    const urlParams = new URLSearchParams(window.location.search);
    let currentPage = parseInt(urlParams.get('page')) || 1;

    // Desactivar submit nativo del formulario para usar AJAX
    filterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        actualizarCatalogo();
    });

    // Escuchar eventos de interacción para recargar asíncronamente
    let searchTimeout;
    buscarInput.addEventListener('input', () => {
        currentPage = 1;
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(actualizarCatalogo, 300);
    });

    categoriaSelect.addEventListener('change', () => {
        currentPage = 1;
        actualizarCatalogo();
    });
    plataformaSelect.addEventListener('change', () => {
        currentPage = 1;
        actualizarCatalogo();
    });
    ordenSelect.addEventListener('change', () => {
        currentPage = 1;
        actualizarCatalogo();
    });

    // Event listeners para los botones de paginación
    if (btnPrev && btnNext) {
        btnPrev.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                actualizarCatalogo();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });

        btnNext.addEventListener('click', () => {
            const maxPages = parseInt(totalPagesSpan.textContent) || 1;
            if (currentPage < maxPages) {
                currentPage++;
                actualizarCatalogo();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }

    // Event listener para limpiar filtros dinámicamente sin recargar la página
    if (btnLimpiar) {
        btnLimpiar.addEventListener('click', () => {
            buscarInput.value = "";
            categoriaSelect.value = "";
            plataformaSelect.value = "";
            ordenSelect.value = "";
            currentPage = 1;
            actualizarCatalogo();
        });
    }

    /**
     * Consume la API /api/productos y actualiza el DOM de forma reactiva.
     */
    function actualizarCatalogo() {
        // Mostrar loader y opacar grid anterior
        if (loader) loader.style.display = 'block';
        if (productsGrid) productsGrid.style.opacity = '0.3';

        // Construir parámetros excluyendo valores vacíos para mantener limpia la URL
        const paramsObj = {};
        if (buscarInput.value.trim()) paramsObj.buscar = buscarInput.value.trim();
        if (categoriaSelect.value) paramsObj.categoria = categoriaSelect.value;
        if (plataformaSelect.value) paramsObj.plataforma = plataformaSelect.value;
        if (ordenSelect.value) paramsObj.orden = ordenSelect.value;
        paramsObj.page = currentPage;

        // Mostrar u ocultar el botón de limpiar filtros dinámicamente
        const tieneFiltros = buscarInput.value.trim() !== "" || 
                             categoriaSelect.value !== "" || 
                             plataformaSelect.value !== "" || 
                             ordenSelect.value !== "";
        if (limpiarContainer) {
            limpiarContainer.style.display = tieneFiltros ? 'flex' : 'none';
        }

        const params = new URLSearchParams(paramsObj);
        const queryString = params.toString();

        // Actualizar la URL de la barra de direcciones sin recargar la página para que persista al volver
        const newUrl = queryString ? `${BASE_URL}/catalogo?${queryString}` : `${BASE_URL}/catalogo`;
        window.history.replaceState({ path: newUrl }, '', newUrl);

        fetch(`${BASE_URL}/api/productos?${queryString}`)
            .then(response => {
                if (!response.ok) throw new Error('Error en respuesta de servidor');
                return response.json();
            })
            .then(res => {
                if (loader) loader.style.display = 'none';
                if (productsGrid) productsGrid.style.opacity = '1';

                if (res.success) {
                    renderizarProductos(res.data);
                    actualizarPaginacionUI(res.page, res.totalPages, res.totalItems);
                } else {
                    console.error('Error reportado por API:', res.error);
                }
            })
            .catch(err => {
                if (loader) loader.style.display = 'none';
                if (productsGrid) productsGrid.style.opacity = '1';
                console.error('Excepción al buscar productos:', err);
            });
    }

    /**
     * Actualiza dinámicamente los controles de interfaz de la paginación.
     */
    function actualizarPaginacionUI(page, totalPages, totalItems) {
        if (!paginationContainer) return;
        
        currentPage = page;
        
        if (totalItems === 0 || totalPages <= 1) {
            paginationContainer.style.display = 'none';
        } else {
            paginationContainer.style.display = 'flex';
            if (currentPageSpan) currentPageSpan.textContent = page;
            if (totalPagesSpan) totalPagesSpan.textContent = totalPages;

            if (btnPrev) btnPrev.disabled = (page <= 1);
            if (btnNext) btnNext.disabled = (page >= totalPages);
        }
    }

    /**
     * Renderiza dinámicamente las tarjetas de producto reconstruyendo el DOM.
     */
    function renderizarProductos(productos) {
        // Limpiar el contenedor actual
        productsGrid.innerHTML = '';

        // Si no hay productos
        if (productos.length === 0) {
            productsGrid.innerHTML = `
                <div class="no-items-message" style="text-align: center; padding: 60px 20px; color: #888; background: var(--card-bg); border-radius: 12px; border: 1px dashed #444; grid-column: 1 / -1; width: 100%;">
                    <i class="fas fa-sad-tear" style="font-size: 4rem; margin-bottom: 20px; color: var(--primary-color);"></i>
                    <h2>No se encontraron resultados</h2>
                    <p>Intenta cambiar los filtros de búsqueda o categoría para encontrar lo que buscas.</p>
                </div>
            `;
            return;
        }

        // Generar las tarjetas
        productos.forEach(prod => {
            const article = document.createElement('article');
            article.className = 'product-card';
            article.setAttribute('data-id', prod.id_producto);

            // Determinar si hay sesión (usando el tag badge del conteo en el DOM o una variable global)
            const usuarioAutenticado = document.getElementById('cart-counter') !== null;

            // Construir HTML de la tarjeta
            let stockBadgeHTML = '';
            if (prod.stock > 0) {
                stockBadgeHTML = `<span class="stock-badge in-stock"><i class="fas fa-check"></i> Disponible (Stock: ${prod.stock})</span>`;
            } else {
                stockBadgeHTML = `<span class="stock-badge out-of-stock"><i class="fas fa-times"></i> Sin stock</span>`;
            }

            let cartActionHTML = '';
            if (prod.stock > 0) {
                if (usuarioAutenticado) {
                    cartActionHTML = `
                        <form action="${BASE_URL}/carrito/agregar" method="POST" class="add-to-cart-form inline-form">
                            <input type="hidden" name="id_producto" value="${prod.id_producto}">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn btn-primary" title="Agregar al Carrito">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </form>
                    `;
                } else {
                    cartActionHTML = `
                        <a href="${BASE_URL}/login" class="btn btn-primary" title="Inicie sesión para comprar">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                    `;
                }
            }

            article.innerHTML = `
                <div class="product-image-container">
                    <img src="${prod.imagen_principal_url}" alt="${prod.nombre}" class="product-img" loading="lazy">
                    <span class="product-platform">${prod.plataforma_nombre}</span>
                </div>
                <div class="product-body">
                    <span class="product-cat-tag" style="font-size: 0.75rem; color: var(--primary-color); font-weight: bold; text-transform: uppercase;">${prod.categoria_nombre}</span>
                    <h3 class="product-title" style="margin-top: 5px;">${prod.nombre}</h3>
                    <p class="product-price">$${formatDecimal(prod.precio)} MXN</p>
                    <div class="product-stock-status">
                        ${stockBadgeHTML}
                    </div>
                </div>
                <div class="product-actions">
                    <a href="${BASE_URL}/producto/${prod.id_producto}" class="btn btn-secondary flex-grow-1" style="text-align: center;">
                        <i class="fas fa-eye"></i> Detalles
                    </a>
                    ${cartActionHTML}
                </div>
            `;

            productsGrid.appendChild(article);
        });
    }

    /**
     * Formatea un número flotante como precio decimal legible.
     */
    function formatDecimal(num) {
        return parseFloat(num).toFixed(2);
    }
});
