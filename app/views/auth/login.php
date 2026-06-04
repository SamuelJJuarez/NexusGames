<?php
/**
 * Vista de Inicio de Sesión - login.php
 */
// Declarar script de validaciones para cargarlo en el footer
$scripts = ['validaciones.js'];
?>
<main class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2>BIENVENIDO A NEXUS</h2>
            <p>Inicia sesión para continuar tu aventura</p>
        </div>

        <form action="<?= BASE_URL ?>/login" method="POST" class="auth-form" id="login-form">
            <div class="form-group">
                <label for="correo"><i class="fas fa-envelope"></i> Correo Electrónico</label>
                <input type="email" name="correo" id="correo" placeholder="ejemplo@nexus.com" required autocomplete="email">
                <span class="error-msg" id="error-correo"></span>
            </div>

            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
                <span class="error-msg" id="error-password"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> INGRESAR
            </button>
        </form>

        <div class="auth-footer">
            <p>¿Aún no tienes cuenta? <a href="<?= BASE_URL ?>/registro">Regístrate gratis aquí</a></p>
        </div>
    </div>
</main>
