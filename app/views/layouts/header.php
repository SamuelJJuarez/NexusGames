<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nexus Gaming - Compra los últimos videojuegos, consolas y accesorios con la mejor experiencia gamer.">
    <meta name="keywords" content="gaming, videojuegos, consolas, accesorios, playstation, xbox, nintendo, pc">
    <meta name="author" content="Nexus Gaming Team">
    
    <title><?= isset($pageTitle) ? $pageTitle : "Nexus Gaming" ?></title>
    
    <!-- Fuentes de Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Estilos CSS Personalizados -->
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/styles.css?v=1.0.13">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css?v=1.0.13">
</head>
<body>
    
    <!-- Alertas Flash del Sistema (Toasts flotantes dinámicos) -->
    <?php if (isset($_SESSION['alerta_exito'])): ?>
        <div class="toast toast-success" id="flash-toast">
            <i class="fas fa-check-circle"></i>
            <span><?= $_SESSION['alerta_exito'] ?></span>
            <button onclick="document.getElementById('flash-toast').style.display='none'">&times;</button>
        </div>
        <?php unset($_SESSION['alerta_exito']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['alerta_error'])): ?>
        <div class="toast toast-error" id="flash-toast">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $_SESSION['alerta_error'] ?></span>
            <button onclick="document.getElementById('flash-toast').style.display='none'">&times;</button>
        </div>
        <?php unset($_SESSION['alerta_error']); ?>
    <?php endif; ?>
