<?php
/**
 * Vista de Formulario de Producto (Creación / Edición) - producto_form.php
 */
$scripts = ['validaciones.js', 'admin.js'];

// Detectar valores si es edición
$id             = ($accion === 'editar') ? (int)$producto['id_producto'] : 0;
$nombre         = ($accion === 'editar') ? htmlspecialchars($producto['nombre']) : '';
$descripcion    = ($accion === 'editar') ? htmlspecialchars($producto['descripcion']) : '';
$precio         = ($accion === 'editar') ? floatval($producto['precio']) : '';
$stock          = ($accion === 'editar') ? intval($producto['stock']) : 0;
$id_categoria   = ($accion === 'editar') ? intval($producto['id_categoria']) : '';
$id_plataforma  = ($accion === 'editar') ? intval($producto['id_plataforma']) : '';
$activo         = ($accion === 'editar') ? (bool)$producto['activo'] : true;
$imagen         = ($accion === 'editar') ? htmlspecialchars($producto['imagen_principal']) : '';

// Preservar estado anterior del listado
$prevPage = isset($prevPage) ? $prevPage : 1;
$prevBuscar = isset($prevBuscar) ? $prevBuscar : '';
$prevPlataforma = isset($prevPlataforma) ? $prevPlataforma : '';

$cancelUrl = BASE_URL . '/admin/productos?page=' . $prevPage;
if (!empty($prevBuscar)) {
    $cancelUrl .= '&buscar=' . urlencode($prevBuscar);
}
if (!empty($prevPlataforma)) {
    $cancelUrl .= '&plataforma=' . $prevPlataforma;
}

$urlForm = ($accion === 'nuevo') 
    ? BASE_URL . '/admin/productos/nuevo' 
    : BASE_URL . '/admin/productos/editar/' . $id . '?page=' . $prevPage . '&buscar=' . urlencode($prevBuscar) . '&plataforma=' . $prevPlataforma;
?>
<div class="product-form-wrapper">
    <div class="back-link" style="margin-bottom: 25px;">
        <a href="<?= $cancelUrl ?>" style="color: var(--primary-color); font-weight: bold; text-decoration: none;"><i class="fas fa-chevron-left"></i> Volver al Listado</a>
    </div>

    <div class="form-card" style="background: var(--card-bg); border: 1px solid var(--primary-color); border-radius: 12px; padding: 40px; box-shadow: 0 0 15px rgba(30, 144, 255, 0.15); max-width: 800px;">
        <h2 style="color: white; font-family: 'Montserrat', sans-serif; font-size: 1.8rem; margin: 0 0 30px 0;">
            <?= ($accion === 'nuevo') ? 'REGISTRAR NUEVO <span class="neon-text">ARTÍCULO</span>' : 'EDITAR DETALLES DE <span class="neon-text">' . $nombre . '</span>' ?>
        </h2>

        <form action="<?= $urlForm ?>" method="POST" class="admin-gamer-form" id="producto-form">
            
            <div class="form-group">
                <label for="nombre_prod"><i class="fas fa-tag"></i> Nombre del Producto *</label>
                <input type="text" name="nombre" id="nombre_prod" placeholder="Nombre comercial del juego, consola o accesorio" value="<?= $nombre ?>" required class="input-gamer">
                <span class="error-msg" id="error-nombre"></span>
            </div>

            <div class="form-group">
                <label for="desc_prod"><i class="fas fa-align-left"></i> Descripción Detallada *</label>
                <textarea name="descripcion" id="desc_prod" placeholder="Descripción extendida del artículo, características técnicas, contenido de empaque, etc." rows="5" required class="textarea-gamer"><?= $descripcion ?></textarea>
                <span class="error-msg" id="error-descripcion"></span>
            </div>

            <div class="form-row" style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="precio_prod"><i class="fas fa-dollar-sign"></i> Precio ($ MXN) *</label>
                    <input type="number" step="0.01" name="price_helper" id="precio_prod_dummy" placeholder="0.00" value="<?= $precio ?>" required class="input-gamer" oninput="document.getElementById('precio_prod').value = this.value">
                    <input type="hidden" name="precio" id="precio_prod" value="<?= $precio ?>">
                    <span class="error-msg" id="error-precio"></span>
                </div>

                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="stock_prod"><i class="fas fa-cubes"></i> Existencia / Stock *</label>
                    <input type="number" name="stock" id="stock_prod" placeholder="0" value="<?= $stock ?>" required class="input-gamer">
                    <span class="error-msg" id="error-stock"></span>
                </div>
            </div>

            <div class="form-row" style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="cat_prod"><i class="fas fa-tags"></i> Categoría *</label>
                    <select name="id_categoria" id="cat_prod" required class="select-gamer">
                        <option value="">-- Selecciona Categoría --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>" <?= ($id_categoria == $cat['id_categoria']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-msg" id="error-categoria"></span>
                </div>

                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="plat_prod"><i class="fas fa-gamepad"></i> Plataforma *</label>
                    <select name="id_plataforma" id="plat_prod" required class="select-gamer">
                        <option value="">-- Selecciona Plataforma --</option>
                        <?php foreach ($plataformas as $plat): ?>
                            <option value="<?= $plat['id_plataforma'] ?>" <?= ($id_plataforma == $plat['id_plataforma']) ? 'selected' : '' ?>><?= htmlspecialchars($plat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error-msg" id="error-plataforma"></span>
                </div>
            </div>

            <!-- Carga de Imagen con Previsualizador -->
            <div class="form-group" style="margin-top: 15px;">
                <label for="imagen"><i class="fas fa-image"></i> Imagen Principal del Producto (URL) *</label>
                <div style="display: flex; gap: 20px; align-items: center; margin-top: 10px; flex-wrap: wrap;">
                    
                    <!-- Previsualizador Dinámico -->
                    <div id="image-preview-box" style="width: 100px; height: 100px; border-radius: 6px; overflow: hidden; border: 1px dashed var(--primary-color); display: flex; align-items: center; justify-content: center; background: #1a1a1a; box-shadow: 0 0 10px rgba(30, 144, 255, 0.1);">
                        <?php if ($accion === 'editar' && !empty($imagen)): ?>
                            <img src="<?= obtenerUrlImagen($imagen) ?>" id="preview-img-tag" style="max-width: 100%; max-height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="far fa-image" id="preview-icon-tag" style="font-size: 2.5rem; color: #555;"></i>
                            <img id="preview-img-tag" style="max-width: 100%; max-height: 100%; object-fit: cover; display: none;">
                        <?php endif; ?>
                    </div>

                    <!-- Input de URL -->
                    <div style="flex-grow: 1;">
                        <input type="url" name="imagen_url" id="imagen" class="input-gamer" placeholder="https://ejemplo.com/imagen.jpg" value="<?= $imagen ?>" style="margin-bottom: 5px;" required>
                        <p style="margin: 0; color: #888; font-size: 0.8rem;">Ingrese la URL directa de la imagen (debe iniciar con http:// o https://).</p>
                        <span class="error-msg" id="error-imagen"></span>
                    </div>
                </div>
            </div>

            <!-- Checkbox Activo -->
            <div class="form-group" style="margin-top: 25px;">
                <label class="checkbox-gamer-wrapper" style="display: inline-flex; align-items: center; gap: 10px; cursor: pointer; color: white;">
                    <input type="checkbox" name="activo" value="1" <?= $activo ? 'checked' : '' ?> class="checkbox-gamer" style="width: 18px; height: 18px; cursor: pointer;">
                    <span>Habilitar artículo en catálogo para venta inmediata.</span>
                </label>
            </div>

            <!-- Botones de Acción -->
            <div style="display: flex; gap: 15px; margin-top: 35px; justify-content: flex-end;">
                <a href="<?= $cancelUrl ?>" class="btn btn-secondary" style="border: 1px solid #555; background: transparent; color: white; padding: 12px 24px;">CANCELAR</a>
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-weight: bold; letter-spacing: 0.5px;">
                    <i class="fas fa-save"></i> GUARDAR PRODUCTO
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Cerrar admin-content y admin-layout divs abiertos por sidebar -->
</div>
</div>
