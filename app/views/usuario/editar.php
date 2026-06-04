<?php
/**
 * Vista de Edición de Perfil - editar.php
 */
// Cargar script de validación en el footer
$scripts = ['validaciones.js'];

// Sanitizar datos del usuario para el formulario
$nombre   = htmlspecialchars($usuario['nombre']);
$apellido = htmlspecialchars($usuario['apellido']);
$correo   = htmlspecialchars($usuario['correo']);
$telefono = htmlspecialchars($usuario['telefono']);
?>
<main class="container" style="padding: 60px 20px; max-width: 800px; margin: 0 auto;">
    <div class="card" style="background: var(--card-bg); border: 1px solid var(--primary-color); border-radius: 12px; padding: 40px; box-shadow: 0 0 15px rgba(30, 144, 255, 0.15);">
        <h2 style="color: white; font-family: 'Montserrat', sans-serif; font-size: 1.8rem; margin: 0 0 30px 0;">
            EDITAR <span class="neon-text">PERFIL GAMER</span>
        </h2>

        <form action="<?= BASE_URL ?>/usuario/perfil/editar" method="POST" class="admin-gamer-form" id="perfil-form">
            <div class="form-row" style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 250px;">
                    <label for="nombre"><i class="fas fa-user"></i> Nombre *</label>
                    <input type="text" name="nombre" id="nombre" value="<?= $nombre ?>" placeholder="Tu nombre" maxlength="20" required class="input-gamer">
                    <span class="error-msg" id="error-nombre"></span>
                </div>
                <div class="form-group" style="flex: 1; min-width: 250px;">
                    <label for="apellido"><i class="fas fa-user"></i> Apellido *</label>
                    <input type="text" name="apellido" id="apellido" value="<?= $apellido ?>" placeholder="Tu apellido" maxlength="20" required class="input-gamer">
                    <span class="error-msg" id="error-apellido"></span>
                </div>
            </div>

            <div class="form-group" style="margin-top: 15px;">
                <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico (No se puede modificar)</label>
                <input type="email" id="correo" value="<?= $correo ?>" readonly disabled class="input-gamer" style="background: rgba(255, 255, 255, 0.02); color: #777; border-color: #222; cursor: not-allowed;">
            </div>

            <div class="form-group" style="margin-top: 15px;">
                <label for="telefono"><i class="fas fa-phone"></i> Teléfono (Opcional)</label>
                <input type="tel" name="telefono" id="telefono" value="<?= $telefono ?>" placeholder="5512345678" maxlength="20" inputmode="numeric" pattern="[0-9]*" class="input-gamer">
                <span class="error-msg" id="error-telefono"></span>
            </div>

            <div style="border-top: 1px solid #333; margin-top: 30px; padding-top: 25px;">
                <h3 style="color: white; font-size: 1.1rem; margin-top: 0; margin-bottom: 15px; font-family: 'Montserrat', sans-serif;">CAMBIAR CONTRASEÑA</h3>
                <p style="color: #888; font-size: 0.85rem; margin-top: 0; margin-bottom: 20px;">Complete estos campos únicamente si desea establecer una nueva contraseña de acceso.</p>
                
                <div class="form-row" style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label for="password"><i class="fas fa-lock"></i> Nueva Contraseña</label>
                        <input type="password" name="password" id="password" placeholder="••••••••" maxlength="50" autocomplete="new-password" class="input-gamer">
                        <span class="error-msg" id="error-password"></span>
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label for="confirm_password"><i class="fas fa-shield-alt"></i> Confirmar Nueva Contraseña</label>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="••••••••" maxlength="50" autocomplete="new-password" class="input-gamer">
                        <span class="error-msg" id="error-confirm-password"></span>
                    </div>
                </div>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 35px; justify-content: flex-end; flex-wrap: wrap;">
                <a href="<?= BASE_URL ?>/usuario/perfil" class="btn btn-secondary" style="border: 1px solid #555; background: transparent; color: white; padding: 12px 24px;">CANCELAR</a>
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-weight: bold; letter-spacing: 0.5px;">
                    <i class="fas fa-save"></i> GUARDAR CAMBIOS
                </button>
            </div>
        </form>
    </div>
</main>
