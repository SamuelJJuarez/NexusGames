<?php
/**
 * Vista de Gestión de Usuarios - usuarios.php
 */
?>
<div class="admin-users-wrapper">
    <div class="admin-section-header" style="margin-bottom: 30px;">
        <h1 style="color: white; font-family: 'Montserrat', sans-serif; font-size: 2.2rem; margin: 0;">GESTIÓN DE <span class="neon-text">USUARIOS</span></h1>
        <p style="color: #aaa; margin: 5px 0 0 0;">Visualiza las cuentas registradas en Nexus, gestiona sus roles o bloquea accesos temporalmente.</p>
    </div>

    <!-- Panel de Filtros de Administración -->
    <section class="filter-panel" style="margin-bottom: 25px; background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);">
        <form action="<?= BASE_URL ?>/admin/usuarios" method="GET" class="filter-form" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
            <!-- Buscador -->
            <div class="filter-group search-group" style="flex: 1; min-width: 250px;">
                <label for="buscar-input" style="color: white; font-weight: bold; font-size: 0.85rem; display: block; margin-bottom: 8px;"><i class="fas fa-search"></i> Buscar Usuario</label>
                <input type="text" name="buscar" id="buscar-input" placeholder="Buscar por nombre, apellido o correo..." value="<?= htmlspecialchars($buscar) ?>" autocomplete="off" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 4px; color: white;">
            </div>

            <!-- Acciones -->
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary" style="padding: 10px 20px; font-weight: bold;"><i class="fas fa-search"></i> Buscar</button>
                <?php if (!empty($buscar)): ?>
                    <a href="<?= BASE_URL ?>/admin/usuarios" class="btn btn-secondary" style="padding: 10px 20px; text-decoration: none; display: inline-flex; align-items: center;"><i class="fas fa-times" style="margin-right: 5px;"></i> Limpiar</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <!-- Tabla General de Usuarios -->
    <div class="table-responsive-gamer">
        <table class="table-gamer">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOMBRE Y APELLIDO</th>
                    <th>CORREO ELECTRÓNICO</th>
                    <th>TELÉFONO</th>
                    <th>FECHA REGISTRO</th>
                    <th>ROL / ACCESO</th>
                    <th style="text-align: center;">ESTADO CUENTA</th>
                    <th style="text-align: center; width: 280px;">MODIFICAR ROL / ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($usuarios)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #888; font-weight: bold;">
                            No se encontraron usuarios que coincidan con la búsqueda.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($usuarios as $usr): ?>
                        <tr class="<?= !$usr['activo'] ? 'row-inactive' : '' ?>" style="<?= !$usr['activo'] ? 'opacity: 0.65; background: rgba(0,0,0,0.25);' : '' ?>">
                            <td class="bold-text">#<?= $usr['id_usuario'] ?></td>
                            <td class="bold-text" style="color: white;"><?= htmlspecialchars($usr['nombre'] . ' ' . $usr['apellido']) ?></td>
                            <td><?= htmlspecialchars($usr['correo']) ?></td>
                            <td><?= htmlspecialchars($usr['telefono'] ? $usr['telefono'] : 'No registrado') ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($usr['fecha_registro'])) ?></td>
                            <td>
                                <span class="badge badge-large <?= ($usr['rol_nombre'] === 'Administrador') ? 'badge-enviado' : 'badge-pendiente' ?>">
                                    <?= htmlspecialchars($usr['rol_nombre']) ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <?php if ($usr['activo']): ?>
                                    <span class="badge badge-pagado"><i class="fas fa-check-circle"></i> Activa</span>
                                <?php else: ?>
                                    <span class="badge badge-cancelado"><i class="fas fa-ban"></i> Suspendida</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 8px; justify-content: center; align-items: center; flex-wrap: wrap;">
                                    
                                    <!-- Cambiar Rol Form (solo si no es el administrador activo) -->
                                    <?php if ($usr['id_usuario'] !== $_SESSION['id_usuario']): ?>
                                        <form action="<?= BASE_URL ?>/admin/usuarios/rol/<?= $usr['id_usuario'] ?>?page=<?= $page ?>&buscar=<?= urlencode($buscar) ?>" method="POST" style="margin: 0; display: inline-flex; gap: 4px;">
                                            <select name="id_rol" onchange="this.form.submit()" class="select-gamer" style="padding: 4px 8px; font-size: 0.8rem; height: 32px; width: 130px; margin: 0;">
                                                <option value="2" <?= ($usr['id_rol'] == 2) ? 'selected' : '' ?>>Cliente</option>
                                                <option value="1" <?= ($usr['id_rol'] == 1) ? 'selected' : '' ?>>Administrador</option>
                                            </select>
                                        </form>

                                        <!-- Alternar Activo/Desactivo -->
                                        <form action="<?= BASE_URL ?>/admin/usuarios/toggle/<?= $usr['id_usuario'] ?>?page=<?= $page ?>&buscar=<?= urlencode($buscar) ?>" method="POST" style="margin: 0;">
                                            <button type="submit" class="btn <?= $usr['activo'] ? 'btn-danger' : 'btn-primary' ?> btn-small" style="padding: 6px 12px; font-size: 0.8rem; height: 32px; font-weight: bold; background: <?= $usr['activo'] ? '#ff4757' : 'var(--primary-color)' ?>; border-color: <?= $usr['activo'] ? '#ff4757' : 'var(--primary-color)' ?>; color: white;">
                                                <?php if ($usr['activo']): ?>
                                                    <i class="fas fa-user-slash"></i> Bloquear
                                                <?php else: ?>
                                                    <i class="fas fa-user-check"></i> Habilitar
                                                <?php endif; ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #666; font-size: 0.8rem; font-style: italic;"><i class="fas fa-lock"></i> Cuenta Propia</span>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginación Administrativa -->
    <?php if (isset($totalPages) && $totalPages > 1): ?>
        <div class="pagination-container" style="margin-top: 30px; display: flex; justify-content: center; align-items: center; gap: 15px;">
            <a href="<?= BASE_URL ?>/admin/usuarios?page=<?= max(1, $page - 1) ?>&buscar=<?= urlencode($buscar) ?>" class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; min-width: 120px; text-decoration: none; <?= ($page <= 1) ? 'pointer-events: none; opacity: 0.5;' : '' ?>">
                <i class="fas fa-chevron-left"></i> Anterior
            </a>
            <span style="color: white; font-weight: bold; font-family: 'Montserrat', sans-serif; font-size: 1rem;">
                Página <?= $page ?> de <?= $totalPages ?>
            </span>
            <a href="<?= BASE_URL ?>/admin/usuarios?page=<?= min($totalPages, $page + 1) ?>&buscar=<?= urlencode($buscar) ?>" class="btn btn-secondary" style="padding: 10px 20px; font-weight: bold; min-width: 120px; text-decoration: none; <?= ($page >= $totalPages) ? 'pointer-events: none; opacity: 0.5;' : '' ?>">
                Siguiente <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Cerrar admin-content y admin-layout divs abiertos por sidebar -->
</div>
</div>
