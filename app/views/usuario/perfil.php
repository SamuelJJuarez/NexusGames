<?php
/**
 * Vista de Perfil de Usuario - perfil.php
 */
?>
<main class="container" style="padding: 60px 20px; max-width: 800px; margin: 0 auto;">
    <div class="card" style="background: var(--card-bg); border: 1px solid var(--primary-color); border-radius: 12px; padding: 40px; box-shadow: 0 0 15px rgba(30, 144, 255, 0.15);">
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 2.5rem; color: white; font-weight: bold; border: 3px solid #111;">
                <?= strtoupper(substr($usuario['nombre'], 0, 1) . substr($usuario['apellido'], 0, 1)) ?>
            </div>
            <h1 style="color: white; font-size: 2rem; margin: 0; font-family: 'Montserrat', sans-serif;">
                <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?>
            </h1>
            <span style="display: inline-block; background: var(--accent-color); color: #111; padding: 6px 16px; border-radius: 20px; font-weight: bold; font-size: 0.85rem; margin-top: 10px; text-shadow: none; font-family: 'Montserrat', sans-serif; letter-spacing: 0.5px;">
                RANGO: <?= htmlspecialchars($usuario['rol_nombre']) ?>
            </span>
        </div>

        <div style="border-top: 1px solid #333; padding-top: 25px;">
            <div class="form-row" style="display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
                <div class="form-group" style="flex: 1; min-width: 250px;">
                    <label style="color: var(--primary-color); font-weight: bold; display: block; margin-bottom: 8px; font-size: 0.85rem; letter-spacing: 0.5px;"><i class="fas fa-user"></i> NOMBRE</label>
                    <p style="color: white; font-size: 1rem; margin: 0; background: rgba(255,255,255,0.02); padding: 12px; border-radius: 6px; border: 1px solid var(--border-color);"><?= htmlspecialchars($usuario['nombre']) ?></p>
                </div>
                <div class="form-group" style="flex: 1; min-width: 250px;">
                    <label style="color: var(--primary-color); font-weight: bold; display: block; margin-bottom: 8px; font-size: 0.85rem; letter-spacing: 0.5px;"><i class="fas fa-user"></i> APELLIDO</label>
                    <p style="color: white; font-size: 1rem; margin: 0; background: rgba(255,255,255,0.02); padding: 12px; border-radius: 6px; border: 1px solid var(--border-color);"><?= htmlspecialchars($usuario['apellido']) ?></p>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="color: var(--primary-color); font-weight: bold; display: block; margin-bottom: 8px; font-size: 0.85rem; letter-spacing: 0.5px;"><i class="fas fa-envelope"></i> CORREO ELECTRÓNICO</label>
                <p style="color: #aaa; font-size: 1rem; margin: 0; background: rgba(255,255,255,0.01); padding: 12px; border-radius: 6px; border: 1px solid #222; cursor: not-allowed;"><?= htmlspecialchars($usuario['correo']) ?> <span style="font-size: 0.75rem; color: #666; margin-left: 10px;">(No modificable)</span></p>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="color: var(--primary-color); font-weight: bold; display: block; margin-bottom: 8px; font-size: 0.85rem; letter-spacing: 0.5px;"><i class="fas fa-phone"></i> TELÉFONO</label>
                <p style="color: white; font-size: 1rem; margin: 0; background: rgba(255,255,255,0.02); padding: 12px; border-radius: 6px; border: 1px solid var(--border-color);"><?= htmlspecialchars($usuario['telefono'] ? $usuario['telefono'] : 'No registrado') ?></p>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="color: var(--primary-color); font-weight: bold; display: block; margin-bottom: 8px; font-size: 0.85rem; letter-spacing: 0.5px;"><i class="fas fa-calendar-alt"></i> FECHA DE REGISTRO</label>
                <p style="color: white; font-size: 1rem; margin: 0; background: rgba(255,255,255,0.02); padding: 12px; border-radius: 6px; border: 1px solid var(--border-color);"><?= date('d/m/Y H:i', strtotime($usuario['fecha_registro'])) ?></p>
            </div>
        </div>

        <div style="margin-top: 35px; display: flex; gap: 15px; justify-content: flex-end; flex-wrap: wrap;">
            <a href="<?= BASE_URL ?>/pedidos/historial" class="btn btn-secondary" style="border: 1px solid #555; background: transparent; color: white;">
                <i class="fas fa-history"></i> Mis Pedidos
            </a>
            <a href="<?= BASE_URL ?>/usuario/perfil/editar" class="btn btn-primary">
                <i class="fas fa-user-edit"></i> Editar Perfil
            </a>
        </div>
    </div>
</main>
