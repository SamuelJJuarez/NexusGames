<?php
/**
 * Vista de Registro de Cuenta - registro.php
 */
// Cargar script de validación en el footer
$scripts = ['validaciones.js'];
?>
<main class="auth-wrapper">
    <div class="auth-card" style="max-width: 550px;">
        <div class="auth-header">
            <h2>CREAR CUENTA</h2>
            <p>Únete a Nexus Gaming y equipa tu inventario</p>
        </div>

        <form action="<?= BASE_URL ?>/registro" method="POST" class="auth-form" id="registro-form">
            <div class="form-row" style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label for="nombre"><i class="fas fa-user"></i> Nombre</label>
                    <input type="text" name="nombre" id="nombre" placeholder="John" maxlength="20"
                        value="<?= htmlspecialchars(isset($oldInput['nombre']) ? $oldInput['nombre'] : '') ?>" required>
                    <span class="error-msg" id="error-nombre"></span>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="apellido"><i class="fas fa-user"></i> Apellido</label>
                    <input type="text" name="apellido" id="apellido" placeholder="Doe" maxlength="20"
                        value="<?= htmlspecialchars(isset($oldInput['apellido']) ? $oldInput['apellido'] : '') ?>"
                        required>
                    <span class="error-msg" id="error-apellido"></span>
                </div>
            </div>

            <div class="form-group">
                <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                <input type="email" name="correo" id="correo" placeholder="ejemplo@nexus.com" maxlength="35"
                    value="<?= htmlspecialchars(isset($oldInput['correo']) ? $oldInput['correo'] : '') ?>" required
                    autocomplete="email">
                <span class="error-msg" id="error-correo"></span>
            </div>

            <div class="form-group">
                <label for="telefono"><i class="fas fa-phone"></i> Teléfono (Opcional)</label>
                <input type="tel" name="telefono" id="telefono" placeholder="5512345678" maxlength="20"
                    inputmode="numeric" pattern="[0-9]*"
                    value="<?= htmlspecialchars(isset($oldInput['telefono']) ? $oldInput['telefono'] : '') ?>">
                <span class="error-msg" id="error-telefono"></span>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña (Mín. 8 caracteres, A-Z, 0-9,
                    especial)</label>
                <input type="password" name="password" id="password" placeholder="••••••••" maxlength="50" required
                    autocomplete="new-password">
                <span class="error-msg" id="error-password"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password"><i class="fas fa-shield-alt"></i> Confirmar Contraseña</label>
                <input type="password" name="confirm_password" id="confirm_password" placeholder="••••••••"
                    maxlength="50" required autocomplete="new-password">
                <span class="error-msg" id="error-confirm-password"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 15px;">
                <i class="fas fa-user-plus"></i> CREAR USUARIO
            </button>
        </form>

        <div class="auth-footer">
            <p>¿Ya tienes una cuenta registrada? <a href="<?= BASE_URL ?>/login">Inicia sesión aquí</a></p>
        </div>
    </div>
</main>