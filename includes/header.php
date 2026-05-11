<?php
require_once __DIR__ . '/fonctions.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="O'CÉANT - Jovi's Juice, des jus 100% naturels sans sucre ajouté ni conservateur. Fabrication artisanale au Cameroun.">
    <meta name="keywords" content="jus naturels, Jovi's Juice, O'CÉANT, jus sans sucre, jus Cameroun, agroalimentaire, commande WhatsApp">
    <meta name="author" content="O'CÉANT">
    <meta property="og:title" content="O'CÉANT - Jovi's Juice | Jus 100% Naturels">
    <meta property="og:description" content="Découvrez nos jus naturels sans sucre, sans conservateur. Commandez directement sur WhatsApp !">
    <meta property="og:type" content="website">
    
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>O'CÉANT - Jovi's Juice</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Outfit:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- CSS Principal -->
    <link rel="stylesheet" href="<?= isset($isAdmin) ? '../' : '' ?>assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= isset($isAdmin) ? '../' : '' ?>assets/images/favicon.png">
</head>
<body>

<?php if (!isset($isAdmin)): ?>
<!-- HEADER SITE PUBLIC -->
<header class="site-header" id="navbar">
    <!-- Top bar -->
    <div class="header-top">
        <div class="container">
            <div class="header-contact">
                <span><i class="fas fa-phone"></i> +237 698 638 227</span>
                <span><i class="fas fa-envelope"></i> contact@oceant.cm</span>
                <span><i class="fas fa-map-marker-alt"></i> Mboamanga, Kribi</span>
            </div>
            <div class="header-social">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/237698638227" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
    
    <!-- Navigation principale -->
    <nav class="navbar">
        <div class="container">
            <a href="<?= isset($isAdmin) ? '../' : '' ?>index.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <div class="logo-text">
                    <h1>O'<span style="color:var(--gold);">céant</span></h1>
                    <span>Jovi's Juice</span>
                </div>
            </a>
            
            <div class="menu-toggle" id="menuToggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            ?>
            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= isset($isAdmin) ? '../' : '' ?>index.php" <?= $current_page == 'index.php' ? 'class="active"' : '' ?>>Accueil</a></li>
                <li><a href="<?= isset($isAdmin) ? '../' : '' ?>a-propos.php" <?= $current_page == 'a-propos.php' ? 'class="active"' : '' ?>>À propos</a></li>
                <li><a href="<?= isset($isAdmin) ? '../' : '' ?>produits.php" <?= $current_page == 'produits.php' ? 'class="active"' : '' ?>>Nos Produits</a></li>
                <li><a href="<?= isset($isAdmin) ? '../' : '' ?>objectifs.php" <?= $current_page == 'objectifs.php' ? 'class="active"' : '' ?>>Vision</a></li>
                <li><a href="<?= isset($isAdmin) ? '../' : '' ?>contact.php" <?= $current_page == 'contact.php' ? 'class="active"' : '' ?>>Contact</a></li>
                <li><a href="<?= isset($isAdmin) ? '../' : '' ?>produits.php" style="background:var(--orange); color:var(--cream) !important; padding:9px 20px !important;">Commander</a></li>
            </ul>
        </div>
    </nav>
</header>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 60) {
        navbar.style.background = 'rgba(8,5,0,0.92)';
        navbar.style.backdropFilter = 'blur(16px)';
        navbar.querySelector('.navbar').style.padding = '10px 0';
    } else {
        navbar.style.background = 'rgba(8,5,0,0.85)';
        navbar.querySelector('.navbar').style.padding = '14px 0';
    }
});
</script>

<?php else: ?>
<!-- HEADER ADMIN -->
<header class="admin-header">
    <div class="container">
        <h2><i class="fas fa-leaf"></i> Administration O'CÉANT</h2>
        <nav class="admin-nav">
            <a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="produits.php"><i class="fas fa-box"></i> Produits</a>
            <a href="messages.php"><i class="fas fa-envelope"></i> Messages</a>
            <a href="../index.php" target="_blank"><i class="fas fa-eye"></i> Voir le site</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </nav>
    </div>
</header>
<?php endif; ?>

<main>
<?= flashMessage(); ?>