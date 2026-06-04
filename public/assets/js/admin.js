/**
 * Nexus Gaming - Acciones e Interacciones del Panel de Administración
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================
    // 1. PREVISUALIZADOR DINÁMICO DE IMAGEN
    //    (Al escribir o pegar URL en formulario de producto)
    // ==========================================
    const imageUrlInput = document.getElementById('imagen');
    const previewImgTag = document.getElementById('preview-img-tag');
    const previewIconTag = document.getElementById('preview-icon-tag');
    const previewBox = document.getElementById('image-preview-box');

    if (imageUrlInput && previewImgTag) {
        // Evento al escribir o pegar la URL
        imageUrlInput.addEventListener('input', function() {
            const url = this.value.trim();
            if (url) {
                previewImgTag.src = url;
                previewImgTag.style.display = 'block';
                if (previewIconTag) previewIconTag.style.display = 'none';
                if (previewBox) previewBox.style.borderColor = 'var(--accent-color)';
                
                // Si la URL no es una imagen válida o falla al cargar
                previewImgTag.onerror = function() {
                    previewImgTag.style.display = 'none';
                    if (previewIconTag) previewIconTag.style.display = 'block';
                    if (previewBox) previewBox.style.borderColor = 'var(--danger-color)';
                };
            } else {
                resetPreview();
            }
        });
    }

    /**
     * Resetea el cuadro de previsualización al estado inicial.
     */
    function resetPreview() {
        if (previewImgTag) {
            previewImgTag.removeAttribute('src');
            previewImgTag.style.display = 'none';
        }
        if (previewIconTag) {
            previewIconTag.style.display = 'block';
        }
        if (previewBox) {
            previewBox.style.borderColor = 'var(--primary-color)';
        }
    }

    // ==========================================
    // 2. MODAL DE CONFIRMACIÓN DE DESACTIVACIÓN DE PRODUCTOS
    // ==========================================
    const confirmModalOverlay = document.getElementById('confirm-modal-overlay');
    const modalProductName = document.getElementById('modal-product-name');
    const modalCancelBtn = document.getElementById('modal-cancel-btn');
    const modalConfirmBtn = document.getElementById('modal-confirm-btn');
    let formToSubmit = null;

    if (confirmModalOverlay) {
        // Seleccionar todos los botones de desactivar en la tabla
        const deleteButtons = document.querySelectorAll('.btn-desactivar');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const formId = this.getAttribute('data-form-id');
                const nombreProducto = this.getAttribute('data-nombre');
                
                formToSubmit = document.getElementById(formId);
                
                if (formToSubmit) {
                    if (modalProductName) modalProductName.textContent = nombreProducto;
                    
                    // Mostrar modal
                    confirmModalOverlay.style.display = 'flex';
                    // Pequeño timeout para transición de CSS
                    setTimeout(() => {
                        confirmModalOverlay.classList.add('active');
                    }, 10);
                }
            });
        });

        // Cerrar modal al dar clic en Cancelar
        if (modalCancelBtn) {
            modalCancelBtn.addEventListener('click', cerrarModal);
        }

        // Cerrar modal al dar clic fuera de la caja
        confirmModalOverlay.addEventListener('click', function(e) {
            if (e.target === confirmModalOverlay) {
                cerrarModal();
            }
        });

        // Confirmar y enviar formulario
        if (modalConfirmBtn) {
            modalConfirmBtn.addEventListener('click', function() {
                if (formToSubmit) {
                    formToSubmit.submit();
                }
            });
        }
    }

    function cerrarModal() {
        if (confirmModalOverlay) {
            confirmModalOverlay.classList.remove('active');
            setTimeout(() => {
                confirmModalOverlay.style.display = 'none';
                formToSubmit = null;
            }, 300); // Coincide con la transición CSS
        }
    }
});
