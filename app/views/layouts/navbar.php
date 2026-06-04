<?php
/**
 * Barra de Navegación Dinámica - Navbar
 */

// Calcular el conteo de ítems del carrito para el usuario logueado
$cantCarrito = 0;
if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
    $carritoModel = new Carrito();
    $cantCarrito = $carritoModel->obtenerConteoItems($_SESSION['id_usuario']);
}
?>
<header class="main-header">
    <div class="header-container">
        <!-- Logo -->
        <a href="<?= BASE_URL ?>" class="logo">
            <span class="nexus-text">NEXUS</span><span class="gaming-text">GAMING</span>
        </a>

        <!-- Botón del menú móvil -->
        <button class="mobile-toggle" id="mobile-menu-btn" aria-label="Abrir Menú">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>

        <!-- Navegación -->
        <nav class="main-nav" id="main-navigation">
            <ul class="nav-links">
                <li><a href="<?= BASE_URL ?>" class="nav-link"><i class="fas fa-home"></i> Inicio</a></li>
                <li><a href="<?= BASE_URL ?>/catalogo" class="nav-link"><i class="fas fa-gamepad"></i> Catálogo</a></li>
                
                <?php if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true): ?>
                    <!-- Rutas para usuarios autenticados -->
                    <li>
                        <a href="<?= BASE_URL ?>/carrito" class="nav-link cart-link-btn">
                            <i class="fas fa-shopping-cart"></i> Carrito
                            <span class="cart-badge" id="cart-counter"><?= $cantCarrito ?></span>
                        </a>
                    </li>
                    
                    <?php if ($_SESSION['rol'] === 'Administrador'): ?>
                        <!-- Ruta para administradores -->
                        <li><a href="<?= BASE_URL ?>/admin/dashboard" class="nav-link admin-indicator"><i class="fas fa-shield-alt"></i> Panel Admin</a></li>
                    <?php endif; ?>

                    <!-- Menú desplegable o enlaces del usuario -->
                    <li class="user-menu-item">
                        <div class="user-profile-trigger">
                            <i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['nombre']) ?>
                        </div>
                        <ul class="user-dropdown">
                            <li><a href="<?= BASE_URL ?>/usuario/perfil"><i class="fas fa-id-card"></i> Mi Perfil</a></li>
                            <li><a href="<?= BASE_URL ?>/pedidos/historial"><i class="fas fa-history"></i> Mis Pedidos</a></li>
                            <li class="divider"></li>
                            <li><a href="<?= BASE_URL ?>/logout" class="logout-link"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <!-- Rutas para visitantes / no autenticados -->
                    <li><a href="<?= BASE_URL ?>/login" class="nav-link-btn login-btn"><i class="fas fa-sign-in-alt"></i> Ingresar</a></li>
                    <li><a href="<?= BASE_URL ?>/registro" class="nav-link-btn register-btn"><i class="fas fa-user-plus"></i> Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
