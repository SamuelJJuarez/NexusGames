    
    <!-- Pie de Página Gamer -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <a href="<?= BASE_URL ?>" class="brand-logo">
                    <span class="nexus-text">NEXUS</span><span class="gaming-text">GAMING</span>
                </a>
                <p>Tu tienda de videojuegos definitiva. Consolas, accesorios y juegos al mejor precio con envíos instantáneos.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Discord"><i class="fab fa-discord"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h3>MENÚ</h3>
                <ul>
                    <li><a href="<?= BASE_URL ?>"><i class="fas fa-chevron-right"></i> Inicio</a></li>
                    <li><a href="<?= BASE_URL ?>/catalogo"><i class="fas fa-chevron-right"></i> Catálogo</a></li>
                    <li><a href="<?= BASE_URL ?>/carrito"><i class="fas fa-chevron-right"></i> Mi Carrito</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h3>SOPORTE</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Preguntas Frecuentes</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Términos de Servicio</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Políticas de Privacidad</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h3>CONTACTO</h3>
                <p><i class="fas fa-map-marker-alt"></i> Av. Gaming 1337, Ciudad Pixel</p>
                <p><i class="fas fa-phone"></i> +52 (55) 8888-9999</p>
                <p><i class="fas fa-envelope"></i> soporte@nexusgaming.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Nexus Gaming. Todos los derechos reservados. | Desarrollado en PHP Puro MVC</p>
        </div>
    </footer>

    <!-- Scripts Javascript Globales -->
    <script>
        // Declarar constante global de URL base para uso en scripts JS
        const BASE_URL = '<?= BASE_URL ?>';
    </script>
    <script src="<?= ASSETS_URL ?>/js/main.js?v=1.0.13"></script>

    <!-- Cargar Scripts Condicionales específicos del controlador/vista -->
    <?php if (isset($scripts) && is_array($scripts)): ?>
        <?php foreach ($scripts as $script): ?>
            <script src="<?= ASSETS_URL ?>/js/<?= $script ?>?v=1.0.13"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
