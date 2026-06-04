/**
 * Nexus Gaming - Script Global Principal
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Alternador de Menú Móvil
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mainNavigation = document.getElementById('main-navigation');

    if (mobileMenuBtn && mainNavigation) {
        mobileMenuBtn.addEventListener('click', () => {
            mainNavigation.classList.toggle('mobile-active');
            mobileMenuBtn.classList.toggle('active');
            
            // Animación de barras hamburguesa
            const bars = mobileMenuBtn.querySelectorAll('.bar');
            if (mainNavigation.classList.contains('mobile-active')) {
                bars[0].style.transform = 'rotate(-45deg) translate(-5px, 6px)';
                bars[1].style.opacity = '0';
                bars[2].style.transform = 'rotate(45deg) translate(-5px, -6px)';
            } else {
                bars[0].style.transform = 'none';
                bars[1].style.opacity = '1';
                bars[2].style.transform = 'none';
            }
        });
    }

    // 2. Auto-desvanecimiento de Alertas Flotantes (Toasts)
    const flashToast = document.getElementById('flash-toast');
    if (flashToast) {
        // Programar cierre a los 4 segundos con desvanecimiento gradual
        setTimeout(() => {
            flashToast.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            flashToast.style.opacity = '0';
            flashToast.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                flashToast.remove();
            }, 500);
        }, 4000);
    }
});

/**
 * Helper global para renderizar notificaciones flotantes dinámicas (Toasts).
 * Útil para avisar de acciones asíncronas del carrito sin recargar la página.
 */
function showToast(message, type = 'success') {
    // Quitar toast anterior si existe
    const oldToast = document.getElementById('flash-toast');
    if (oldToast) oldToast.remove();

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.id = 'flash-toast';
    
    const icon = document.createElement('i');
    icon.className = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
    
    const span = document.createElement('span');
    span.textContent = message;
    
    const btn = document.createElement('button');
    btn.innerHTML = '&times;';
    btn.onclick = () => toast.remove();
    
    toast.appendChild(icon);
    toast.appendChild(span);
    toast.appendChild(btn);
    
    document.body.appendChild(toast);
    
    // Desvanecer automáticamente
    setTimeout(() => {
        toast.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            toast.remove();
        }, 500);
    }, 4000);
}
