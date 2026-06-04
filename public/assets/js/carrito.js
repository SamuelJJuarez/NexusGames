/**
 * Nexus Gaming - Operaciones Asíncronas del Carrito de Compras
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================================
    // INTERCEPTAR ADICIÓN AL CARRITO (Event Delegation)
    // Funciona para landing page, catálogo estático y AJAX.
    // ==========================================================
    document.addEventListener('submit', (e) => {
        if (e.target && e.target.classList.contains('add-to-cart-form')) {
            e.preventDefault();
            
            const form = e.target;
            const id_producto = form.querySelector('input[name="id_producto"]').value;
            const cantidad = form.querySelector('input[name="cantidad"]').value;
            
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true; // Prevenir doble clic

            fetch(`${BASE_URL}/api/carrito/agregar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    id_producto: parseInt(id_producto),
                    cantidad: parseInt(cantidad)
                })
            })
            .then(response => {
                if (submitBtn) submitBtn.disabled = false;
                
                if (response.status === 401) {
                    // Redirigir a login si expiró sesión
                    showToast('Debes iniciar sesión para agregar productos.', 'error');
                    setTimeout(() => { window.location.href = `${BASE_URL}/login`; }, 1500);
                    return null;
                }
                
                if (!response.ok) throw new Error('Error de conexión');
                return response.json();
            })
            .then(res => {
                if (!res) return;

                if (res.success) {
                    // Mostrar notificación
                    showToast(res.message, 'success');

                    // Actualizar el contador en la barra superior
                    const badge = document.getElementById('cart-counter');
                    if (badge) {
                        badge.textContent = res.items_count;
                        
                        // Añadir micro-animación gamer de escala
                        badge.style.transform = 'scale(1.3)';
                        badge.style.transition = 'transform 0.2s ease';
                        
                        setTimeout(() => {
                            badge.style.transform = 'none';
                        }, 250);
                    }
                } else {
                    showToast(res.error, 'error');
                }
            })
            .catch(err => {
                if (submitBtn) submitBtn.disabled = false;
                console.error('Error al agregar al carrito:', err);
                showToast('Ocurrió un error al procesar el carrito.', 'error');
            });
        }
    });

    // ==========================================================
    // ACTUALIZACIÓN DE CANTIDADES DENTRO DE VISTA DE CARRITO (AJAX)
    // ==========================================================
    const qtyInputs = document.querySelectorAll('.cart-qty-input');
    qtyInputs.forEach(input => {
        input.addEventListener('change', (e) => {
            const inputField = e.target;
            const card = inputField.closest('.cart-item-card');
            if (!card) return;

            const id_producto = card.getAttribute('data-producto-id');
            const cantidad = parseInt(inputField.value);
            const stockMax = parseInt(inputField.max);

            // Validar límites
            if (cantidad > stockMax) {
                inputField.value = stockMax;
                showToast(`Lo sentimos, el stock disponible es de ${stockMax} unidades.`, 'error');
                return;
            }
            if (cantidad <= 0) {
                // Si cantidad es 0, mandar a confirmación o disparar submit para quitar
                if (confirm('¿Deseas remover este artículo de tu carrito?')) {
                    const removeForm = card.querySelector('.remove-item-form');
                    if (removeForm) removeForm.submit();
                } else {
                    inputField.value = 1;
                }
                return;
            }

            // Realizar cambio asíncrono
            const formData = new FormData();
            formData.append('id_producto', id_producto);
            formData.append('cantidad', cantidad);

            // Opacar la fila para dar feedback visual
            card.style.opacity = '0.5';

            fetch(`${BASE_URL}/carrito/actualizar`, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                card.style.opacity = '1';
                if (!response.ok) throw new Error('Error de servidor');
                // Dado que actualiza redireccionando, podemos opcionalmente
                // recargar la página para recalcular o recargar la vista.
                // Sin embargo, para cumplir una manipulación fluida del DOM sin parpadeo:
                // Redirigimos fluidamente al carrito para refrescar stock/subtotales
                window.location.reload();
            })
            .catch(err => {
                card.style.opacity = '1';
                console.error(err);
                showToast('No se pudo modificar la cantidad.', 'error');
            });
        });
    });
});

/**
 * Modifica la cantidad del carrito y dispara el evento change para actualizar mediante AJAX.
 */
window.adjustCartQty = function(productId, amount) {
    const input = document.getElementById('qty-input-' + productId);
    if (!input) return;
    
    let val = parseInt(input.value) + amount;
    const min = parseInt(input.min) || 1;
    const max = parseInt(input.max) || 1;
    
    if (val < min) val = min;
    if (val > max) val = max;
    
    if (val !== parseInt(input.value)) {
        input.value = val;
        // Lanzar evento change para que sea detectado por el Listener asíncrono
        const event = new Event('change', { bubbles: true });
        input.dispatchEvent(event);
    }
};
