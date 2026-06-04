<?php
/**
 * Sidebar Administrativo - Admin Sidebar
 */
?>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h3 style="color: var(--accent-color); margin: 0; font-family: 'Montserrat', sans-serif; font-size: 1.2rem; text-shadow: 0 0 10px rgba(0, 255, 127, 0.3);">
                <i class="fas fa-toolbox"></i> NEXUS CONTROL
            </h3>
            <p style="color: #888; font-size: 0.8rem; margin: 5px 0 0 0;">Rol: Administrador</p>
        </div>
        
        <nav class="sidebar-nav">
            <ul>
                <li>
                    <a href="<?= BASE_URL ?>/admin/dashboard" class="<?= (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/productos" class="<?= (strpos($_SERVER['REQUEST_URI'], 'productos') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-box-open"></i> Productos
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/usuarios" class="<?= (strpos($_SERVER['REQUEST_URI'], 'usuarios') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-users"></i> Usuarios
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/admin/pedidos" class="<?= (strpos($_SERVER['REQUEST_URI'], 'pedidos') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-receipt"></i> Pedidos
                    </a>
                </li>
                <li class="nav-divider" style="height: 1px; background: #333; margin: 15px 0;"></li>
                <li>
                    <a href="<?= BASE_URL ?>" style="color: #bbb;">
                        <i class="fas fa-store"></i> Ver Sitio Web
                    </a>
                </li>
                <li>
                    <a href="<?= BASE_URL ?>/logout" style="color: #ff4757;">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </li>
            </ul>
        </nav>
    </aside>
    <div class="admin-content">
