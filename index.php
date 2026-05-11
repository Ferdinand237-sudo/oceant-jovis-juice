<?php
$pageTitle = "Accueil";
require_once 'includes/db.php';
require_once 'includes/fonctions.php';

// Récupérer les produits mis en avant
$stmt = $pdo->query("SELECT * FROM produits WHERE en_avant = 1 AND actif = 1 LIMIT 6");
$produits_phares = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<!-- BANNIÈRE PROMOTIONNELLE -->
<div class="promo-banner" id="promoBanner">
    <div class="container">
        <p>
            🎉 <strong>OFFRE DE LANCEMENT</strong> : 
            -10% sur votre première commande avec le code <strong>JOVIS10</strong>
            <span id="promoCountdown"></span>
        </p>
        <button class="promo-close" onclick="document.getElementById('promoBanner').style.display='none'" aria-label="Fermer">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<!-- HERO -->
<section id="hero" class="hero">
    <canvas id="particles-canvas"></canvas>

    <div class="container" style="position:relative; z-index:2; display:flex; align-items:center; justify-content:center; min-height:100vh;">
        <div class="hero-content">
            <div class="hero-eyebrow">Transformation Agroalimentaire · Kribi, Cameroun</div>
            <h1 class="hero-h1">
                <span class="stroke-text">La Nature</span>
                <em>dans chaque</em>
                Goutte.
            </h1>
            <p class="hero-p">Jus naturels artisanaux, pressés sans sucre ajouté ni conservateur. Parce que votre santé mérite ce qu'il y a de meilleur.</p>
            <div class="hero-btns">
                <a href="produits.php" class="btn-main">Découvrir nos saveurs →</a>
                <a href="a-propos.php" class="btn-outline">Notre histoire</a>
            </div>
        </div>
    </div>

    <div class="hero-visual">
        <div class="glow-ring"></div>
        <div class="glow-ring"></div>
        <div class="glow-ring"></div>
        <div class="bottles-float">
            <!-- Bouteille Ananas -->
            <svg class="bottle-svg" width="90" height="240" viewBox="0 0 90 240">
                <defs>
                    <linearGradient id="b1g" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#E8520A"/>
                        <stop offset="100%" stop-color="#FF8C42"/>
                    </linearGradient>
                </defs>
                <rect x="30" y="0" width="30" height="20" rx="6" fill="#2A1800"/>
                <path d="M20,20 Q10,40 10,60 L10,210 Q10,230 45,230 Q80,230 80,210 L80,60 Q80,40 70,20 Z" fill="url(#b1g)" opacity="0.9"/>
                <rect x="15" y="90" width="60" height="60" rx="4" fill="rgba(255,255,255,0.08)"/>
                <text x="45" y="126" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="9" font-family="Outfit" font-weight="600" letter-spacing="1">ANANAS</text>
                <ellipse cx="45" cy="60" rx="25" ry="10" fill="rgba(255,255,255,0.05)"/>
            </svg>
            
            <!-- Bouteille Baobab -->
            <svg class="bottle-svg" width="90" height="240" viewBox="0 0 90 240">
                <defs>
                    <linearGradient id="b2g" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#8B4513"/>
                        <stop offset="100%" stop-color="#C4722A"/>
                    </linearGradient>
                </defs>
                <rect x="30" y="0" width="30" height="20" rx="6" fill="#1A0A00"/>
                <path d="M20,20 Q10,40 10,60 L10,210 Q10,230 45,230 Q80,230 80,210 L80,60 Q80,40 70,20 Z" fill="url(#b2g)" opacity="0.9"/>
                <rect x="15" y="90" width="60" height="60" rx="4" fill="rgba(255,255,255,0.08)"/>
                <text x="45" y="126" text-anchor="middle" fill="rgba(255,255,255,0.7)" font-size="9" font-family="Outfit" font-weight="600" letter-spacing="1">BAOBAB</text>
                <ellipse cx="45" cy="60" rx="25" ry="10" fill="rgba(255,255,255,0.05)"/>
            </svg>
            
            <!-- Bouteille Gingembre -->
            <svg class="bottle-svg" width="90" height="240" viewBox="0 0 90 240">
                <defs>
                    <linearGradient id="b3g" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0%" stop-color="#C8B400"/>
                        <stop offset="100%" stop-color="#F5D800"/>
                    </linearGradient>
                </defs>
                <rect x="30" y="0" width="30" height="20" rx="6" fill="#201C00"/>
                <path d="M20,20 Q10,40 10,60 L10,210 Q10,230 45,230 Q80,230 80,210 L80,60 Q80,40 70,20 Z" fill="url(#b3g)" opacity="0.85"/>
                <rect x="15" y="90" width="60" height="60" rx="4" fill="rgba(255,255,255,0.08)"/>
                <text x="45" y="120" text-anchor="middle" fill="rgba(0,0,0,0.5)" font-size="8" font-family="Outfit" font-weight="600" letter-spacing="1">GINGEMBRE</text>
                <ellipse cx="45" cy="60" rx="25" ry="10" fill="rgba(255,255,255,0.05)"/>
            </svg>
        </div>
    </div>

    <div class="scroll-hint">
        <div class="scroll-line"></div>
        Défiler
    </div>
</section>

<!-- TICKER -->
<div class="ticker-wrap">
    <div class="ticker-inner">
        <span class="ticker-item">100% Naturel</span>
        <span class="ticker-item">Sans sucre ajouté</span>
        <span class="ticker-item">Sans conservateur</span>
        <span class="ticker-item">Artisanal</span>
        <span class="ticker-item">Kribi, Cameroun</span>
        <span class="ticker-item">Jovi's Juice</span>
        <span class="ticker-item">O'Céant</span>
        <span class="ticker-item">100% Naturel</span>
        <span class="ticker-item">Sans sucre ajouté</span>
        <span class="ticker-item">Sans conservateur</span>
        <span class="ticker-item">Artisanal</span>
        <span class="ticker-item">Kribi, Cameroun</span>
        <span class="ticker-item">Jovi's Juice</span>
        <span class="ticker-item">O'Céant</span>
    </div>
</div>

<!-- SECTION NOS VALEURS -->
<section id="about" style="background: var(--dark2); padding: 80px 0;">
    <div class="container">
        <div style="text-align:center; margin-bottom:48px;">
            <div class="section-tag reveal" style="justify-content:center;">Nos valeurs</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                Pourquoi choisir<br><em style="color:var(--orange);font-style:italic">Jovi's Juice ?</em>
            </h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">🍃</div>
                <h3>100% Naturel</h3>
                <p>Jus élaborés exclusivement à partir de fruits et légumes frais, soigneusement sélectionnés auprès des producteurs locaux.</p>
            </div>
            
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon">🚫</div>
                <h3>Zéro Sucre Ajouté</h3>
                <p>La douceur que vous goûtez provient uniquement des fruits. Idéal pour les diabétiques et les personnes soucieuses de leur santé.</p>
            </div>
            
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon">🧪</div>
                <h3>Sans Conservateur</h3>
                <p>Processus artisanal et méthodes de conservation naturelles. Aucun additif chimique, jamais.</p>
            </div>
            
            <div class="feature-card reveal reveal-delay-3">
                <div class="feature-icon">🤝</div>
                <h3>Impact Social</h3>
                <p>Vous contribuez à réduire le gaspillage alimentaire et à soutenir les agriculteurs locaux camerounais.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION PRODUITS PHARES -->
<?php if (!empty($produits_phares)): ?>
<section id="products" style="background: var(--dark); padding: 80px 0;">
    <div class="container">
        <div class="products-header">
            <div>
                <div class="section-tag reveal">Nos produits phares</div>
                <h2 class="section-title reveal reveal-delay-1">
                    Jovi's Juice —<br><em style="color:var(--gold);font-style:italic">l'excellence naturelle</em>
                </h2>
            </div>
            <a href="produits.php" class="btn-main reveal reveal-delay-2">Voir tout →</a>
        </div>
        
        <div class="products-grid-home">
            <?php foreach ($produits_phares as $produit): ?>
            <div class="product-card-home reveal">
                <div class="product-card-img">
                    <img src="uploads/<?= e($produit['image']) ?>" 
                         alt="<?= e($produit['nom']) ?>"
                         onerror="this.src='assets/images/default-product.jpg'">
                    <?php if ($produit['en_avant']): ?>
                        <span class="product-badge-home">⭐ Populaire</span>
                    <?php endif; ?>
                </div>
                <div class="product-card-body">
                    <h4 class="product-card-name"><?= e($produit['nom']) ?></h4>
                    <p class="product-card-desc"><?= e(tronquer($produit['description'], 80)) ?></p>
                    
                    <div class="product-card-footer">
                        <div>
                            <span class="product-card-price"><?= e($produit['prix']) ?></span>
                            <span class="product-card-qty"><?= e($produit['quantite']) ?></span>
                        </div>
                    </div>
                    
                    <button class="btn-ajouter-panier" 
                            data-nom="<?= e($produit['nom']) ?>" 
                            data-prix="<?= e($produit['prix']) ?>" 
                            data-quantite="<?= e($produit['quantite']) ?>"
                            onclick="miniPanier.ajouterProduit('<?= e(addslashes($produit['nom'])) ?>', '<?= e(addslashes($produit['prix'])) ?>', '<?= e(addslashes($produit['quantite'])) ?>')">
                        <i class="fas fa-cart-plus"></i> Ajouter au panier
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SECTION TÉMOIGNAGES -->
<section style="background: linear-gradient(160deg, var(--dark3), #0D1A05); padding: 80px 0;">
    <div class="container">
        <div style="text-align:center; margin-bottom:48px;">
            <div class="section-tag reveal" style="justify-content:center;">Témoignages</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                Ce que disent<br><em style="color:var(--orange);font-style:italic">nos clients</em>
            </h2>
        </div>
        
        <div class="temoignages-slider" id="temoignagesSlider">
            <div class="temoignages-track">
                <?php
                $temoignages = [
                    ['MD', 'Marie D.', 'Cliente fidèle depuis 2023', 'Depuis que j\'ai découvert Jovi\'s Juice, je ne bois plus de jus industriels ! Le jus d\'ananas est mon préféré, on sent vraiment le goût du fruit frais. Et en plus, c\'est sans sucre ajouté ! 🍍'],
                    ['PB', 'Paul B.', 'Sportif & Client régulier', 'Le jus gingembre-citron est une tuerie ! Parfait pour mes matins. Je recommande à tous ceux qui veulent prendre soin de leur santé. Service client au top sur WhatsApp ! 👌🏾'],
                    ['SC', 'Sophie C.', 'Maman de 3 enfants', 'Enfin des jus naturels de qualité au Cameroun ! Je commande chaque semaine pour ma famille. Le cocktail mangue-passion fait l\'unanimité à la maison. 🥭'],
                    ['JM', 'Jean-Marc K.', 'Client soucieux de sa santé', 'Je suis diabétique et trouver des jus sans sucre ajouté est un vrai défi. Merci O\'CÉANT pour ces produits qui respectent ma santé ! Mon médecin valide à 100%. 💚'],
                ];
                foreach ($temoignages as $t):
                ?>
                <div class="temoignage-card">
                    <div class="temoignage-stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="temoignage-texte">"<?= $t[3] ?>"</p>
                    <div class="temoignage-auteur">
                        <div class="temoignage-avatar"><?= $t[0] ?></div>
                        <div>
                            <strong><?= $t[1] ?></strong>
                            <span><?= $t[2] ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="temoignages-dots">
                <span class="dot active" data-index="0"></span>
                <span class="dot" data-index="1"></span>
                <span class="dot" data-index="2"></span>
                <span class="dot" data-index="3"></span>
            </div>
            
            <button class="temoignages-prev" onclick="moveSlide(-1)" aria-label="Précédent">❮</button>
            <button class="temoignages-next" onclick="moveSlide(1)" aria-label="Suivant">❯</button>
        </div>
        
        <div style="text-align:center; margin-top:32px;">
            <a href="https://wa.me/237698638227" target="_blank" class="btn-main" style="background:#25D366;">
                <i class="fab fa-whatsapp"></i> Donnez votre avis sur WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- SECTION FONDATRICE -->
<section style="background: var(--dark2); padding: 80px 0;">
    <div class="container">
        <div class="founder-grid">
            <div class="founder-visual reveal">
                <div class="founder-accent"></div>
                <div class="founder-frame">
                    <!-- BALISE IMAGE POUR LA PHOTO DE LA FONDATRICE -->
                    <img src="assets/images/mme-nkoumou.jpeg" 
                         alt="Mme NKOUmou NJALA ALEXIS JOSIANE - Fondatrice d'O'CÉANT"
                         class="founder-photo"
                         onerror="this.style.display='none'; this.parentNode.querySelector('.founder-placeholder').style.display='flex';">
                    <div class="founder-placeholder" style="display:none;">👩🏾‍🔬</div>
                    
                </div>
            </div>
            <div class="founder-right">
                <div class="section-tag reveal">La fondatrice</div>
                <h2 class="founder-title reveal reveal-delay-1">
                    Une ingénieure<br>au service de la<br><em>santé naturelle</em>
                </h2>
                <p class="founder-p reveal reveal-delay-2">
                    <strong style="color:var(--orange);">Ingénieur de conception des Industries AgroAlimentaires</strong>, 
                    <strong>Mme NKOUmou NJALA ALEXIS JOSIANE</strong> a fondé 
                    <strong style="color:var(--orange);">O'CÉANT</strong> en 2023 avec une mission claire : 
                    offrir des jus 100% naturels, sans sucre ajouté ni conservateur, pour améliorer 
                    la santé et le bien-être de la population camerounaise.
                </p>
                <p class="founder-p reveal reveal-delay-3">
                    Son expertise technique et sa passion pour la nutrition sont au cœur de chaque 
                    bouteille <strong style="color:var(--gold);">Jovi's Juice</strong>. Face au gaspillage 
                    alimentaire et aux boissons industrielles nocives, elle a choisi d'agir concrètement.
                </p>
                <div class="founder-credentials reveal reveal-delay-4">
                    <div class="cred"><div class="cred-dot"></div>Ingénieure Agroalimentaire</div>
                    <div class="cred"><div class="cred-dot"></div>Entrepreneure</div>
                    <div class="cred"><div class="cred-dot"></div>Promotrice O'CÉANT</div>
                    <div class="cred"><div class="cred-dot"></div>Fondé en 2023 · Kribi</div>
                </div>
                <a href="a-propos.php" class="btn-main reveal reveal-delay-4" style="margin-top:20px; display:inline-block;">En savoir plus →</a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION CALL TO ACTION -->
<section style="text-align:center; padding: 80px 0; position:relative; overflow:hidden; background:var(--dark);">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); font-family:'Playfair Display',serif; font-size:clamp(100px,15vw,200px); font-weight:900; color:rgba(232,82,10,0.02); white-space:nowrap; pointer-events:none; letter-spacing:-5px;">NATURE</div>
    <div class="container" style="position:relative; z-index:1;">
        <div class="section-tag reveal" style="justify-content:center;">Commander</div>
        <h2 class="reveal reveal-delay-1" style="font-family:'Playfair Display',serif; font-size:clamp(28px,4vw,48px); font-weight:900; margin-bottom:16px; color:var(--cream);">
            Prêt à goûter<br>la <em style="color:var(--orange);font-style:italic;">différence</em> ?
        </h2>
        <p class="reveal reveal-delay-2" style="color:rgba(253,246,236,0.45); margin-bottom:32px; max-width:500px; margin-left:auto; margin-right:auto;">
            Commandez dès maintenant et découvrez le goût authentique des fruits frais.
        </p>
        <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
            <a href="produits.php" class="btn-main reveal reveal-delay-2">Voir nos produits</a>
            <a href="https://wa.me/237698638227" target="_blank" class="btn-main reveal reveal-delay-3" style="background:#25D366;">
                <i class="fab fa-whatsapp"></i> Commander sur WhatsApp
            </a>
        </div>
    </div>
</section>

<style>
/* ============================================
   STYLES SPÉCIFIQUES À L'ACCUEIL
   ============================================ */

/* --- HERO --- */
.hero {
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: radial-gradient(ellipse 80% 60% at 70% 50%, rgba(232,82,10,0.1) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 10% 80%, rgba(28,74,14,0.12) 0%, transparent 50%),
                var(--dark);
    padding: 0;
}

.hero-content {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
    padding: 120px 20px 80px;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 11px;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 24px;
    justify-content: center;
}

.hero-eyebrow::before {
    content: '';
    display: block;
    width: 24px;
    height: 1px;
    background: var(--gold);
}

.hero-h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(40px, 8vw, 80px);
    font-weight: 900;
    line-height: 1.05;
    margin-bottom: 20px;
    color: var(--cream);
}

.hero-h1 em {
    font-style: italic;
    color: var(--orange);
    display: block;
}

.hero-h1 .stroke-text {
    -webkit-text-stroke: 1px rgba(253,246,236,0.25);
    color: transparent;
    display: block;
}

.hero-p {
    font-size: 16px;
    color: rgba(253,246,236,0.55);
    line-height: 1.8;
    max-width: 500px;
    margin: 0 auto 36px;
    font-weight: 300;
}

.hero-btns {
    display: flex;
    gap: 14px;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-main {
    background: var(--orange);
    color: var(--cream) !important;
    padding: 15px 32px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 1px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-block;
}

.btn-main:hover {
    background: var(--orange2);
    transform: scale(1.03);
    color: var(--cream) !important;
}

.btn-outline {
    color: rgba(253,246,236,0.55) !important;
    padding: 15px 28px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 1px;
    text-decoration: none;
    border: 0.5px solid rgba(253,246,236,0.2);
    cursor: pointer;
    transition: all 0.3s;
    display: inline-block;
}

.btn-outline:hover {
    border-color: var(--gold);
    color: var(--gold) !important;
}

.hero-visual {
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 45%;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}

.bottles-float {
    position: relative;
    width: 350px;
    height: 480px;
}

.bottle-svg {
    position: absolute;
    animation: floatBottle 6s ease-in-out infinite;
}

.bottle-svg:nth-child(1) { left: 40px; top: 30px; animation-delay: 0s; }
.bottle-svg:nth-child(2) { left: 140px; top: 0px; animation-delay: -2s; }
.bottle-svg:nth-child(3) { left: 230px; top: 50px; animation-delay: -4s; }

@keyframes floatBottle {
    0%, 100% { transform: translateY(0px) rotate(-2deg); }
    50% { transform: translateY(-16px) rotate(2deg); }
}

.glow-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px solid rgba(232,82,10,0.1);
    animation: pulseRing 4s ease-in-out infinite;
    pointer-events: none;
}

.glow-ring:nth-child(1) { width: 280px; height: 280px; top: 50%; left: 50%; transform: translate(-50%,-50%); }
.glow-ring:nth-child(2) { width: 400px; height: 400px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 1s; opacity: 0.5; }
.glow-ring:nth-child(3) { width: 520px; height: 520px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-delay: 2s; opacity: 0.25; }

@keyframes pulseRing {
    0%, 100% { opacity: 0.06; transform: translate(-50%,-50%) scale(1); }
    50% { opacity: 0.15; transform: translate(-50%,-50%) scale(1.02); }
}

.scroll-hint {
    position: absolute;
    bottom: 32px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(253,246,236,0.25);
    z-index: 2;
}

.scroll-line {
    width: 36px;
    height: 1px;
    background: linear-gradient(90deg, var(--orange), transparent);
    position: relative;
    overflow: hidden;
}

.scroll-line::after {
    content: '';
    position: absolute;
    left: -100%;
    top: 0;
    width: 100%;
    height: 100%;
    background: white;
    animation: scanLine 2s ease-in-out infinite;
}

@keyframes scanLine {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* --- TICKER --- */
.ticker-wrap {
    background: var(--orange);
    padding: 12px 0;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
    z-index: 5;
}

.ticker-inner {
    display: inline-flex;
    animation: ticker 25s linear infinite;
}

.ticker-item {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    font-size: 11px;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(8,5,0,0.7);
    font-weight: 500;
    padding: 0 24px;
}

.ticker-item::before {
    content: '✦';
    color: rgba(8,5,0,0.4);
    font-size: 7px;
}

@keyframes ticker {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

/* --- BANNIÈRE PROMO (corrigée) --- */
.promo-banner {
    background: var(--orange);
    padding: 10px 0;
    position: relative;
    z-index: 999;
}

.promo-banner .container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.promo-banner p {
    color: #FFF !important;
    font-weight: 500;
    font-size: 0.85rem;
    margin: 0;
}

.promo-banner strong {
    color: #FFF !important;
}

.promo-close {
    background: rgba(0,0,0,0.2);
    border: none;
    color: #FFF;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s;
}

.promo-close:hover {
    background: rgba(0,0,0,0.35);
}

#promoCountdown {
    background: rgba(0,0,0,0.2);
    color: #FFF !important;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    margin-left: 8px;
    display: inline-block;
}

/* --- PRODUITS GRID (responsive) --- */
.products-grid-home {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 20px;
}

.product-card-home {
    background: var(--dark2);
    border-radius: 16px;
    border: 0.5px solid rgba(245,166,35,0.1);
    overflow: hidden;
    transition: all 0.3s;
}

.product-card-home:hover {
    border-color: rgba(232,82,10,0.35);
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.4);
}

.product-card-img {
    position: relative;
    width: 100%;
    height: 180px;
    background: rgba(232,82,10,0.05);
    overflow: hidden;
}

.product-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.product-card-home:hover .product-card-img img {
    transform: scale(1.05);
}

.product-badge-home {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--orange);
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.7rem;
    font-weight: 500;
    letter-spacing: 0.5px;
}

.product-card-body {
    padding: 16px;
}

.product-card-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--cream);
    margin-bottom: 6px;
}

.product-card-desc {
    font-size: 0.8rem;
    color: rgba(253,246,236,0.45);
    line-height: 1.5;
    margin-bottom: 12px;
}

.product-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 10px;
    border-top: 0.5px solid rgba(245,166,35,0.08);
    margin-bottom: 10px;
}

.product-card-price {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--orange);
}

.product-card-qty {
    font-size: 0.7rem;
    color: rgba(253,246,236,0.3);
    letter-spacing: 1px;
    margin-left: 8px;
}

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 36px;
    flex-wrap: wrap;
    gap: 16px;
}

/* --- FONDATRICE --- */
.founder-grid {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 50px;
    align-items: center;
}

.founder-visual {
    position: relative;
}

.founder-frame {
    width: 100%;
    aspect-ratio: 3/4;
    background: linear-gradient(135deg, rgba(232,82,10,0.08), rgba(28,74,14,0.1));
    border-radius: 28px;
    border: 1px solid rgba(232,82,10,0.15);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.founder-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 28px;
}

.founder-placeholder {
    font-size: 80px;
    opacity: 0.2;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
}

.founder-tag {
    position: absolute;
    bottom: 16px;
    left: 16px;
    right: 16px;
    background: rgba(8,5,0,0.9);
    backdrop-filter: blur(12px);
    border: 0.5px solid rgba(232,82,10,0.3);
    border-radius: 12px;
    padding: 10px 14px;
    text-align: center;
}

.founder-tag-name {
    font-family: 'Playfair Display', serif;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--cream);
    margin-bottom: 2px;
}

.founder-tag-role {
    font-size: 0.65rem;
    color: var(--gold);
    letter-spacing: 2px;
    text-transform: uppercase;
}

.founder-accent {
    position: absolute;
    top: -16px;
    right: -16px;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(232,82,10,0.2), transparent);
    pointer-events: none;
}

.founder-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(24px, 3.5vw, 38px);
    font-weight: 900;
    line-height: 1.2;
    margin-bottom: 16px;
    color: var(--cream);
}

.founder-title em {
    color: var(--orange);
    font-style: italic;
}

.founder-p {
    font-size: 0.9rem;
    color: rgba(253,246,236,0.5);
    line-height: 1.8;
    font-weight: 300;
    margin-bottom: 10px;
}

.founder-credentials {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 20px;
}

.cred {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    color: rgba(253,246,236,0.4);
    letter-spacing: 0.5px;
}

.cred-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: var(--orange);
    flex-shrink: 0;
}

/* --- PARTICLES --- */
#particles-canvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 0;
}

/* --- RESPONSIVE --- */
@media (max-width: 1024px) {
    .hero-visual {
        opacity: 0.25;
        width: 60%;
    }
    
    .founder-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .founder-frame {
        max-width: 380px;
        margin: 0 auto;
        aspect-ratio: 1/1;
    }
}

@media (max-width: 768px) {
    .hero-content {
        padding: 100px 16px 60px;
    }
    
    .hero-h1 {
        font-size: clamp(32px, 12vw, 52px);
    }
    
    .hero-visual {
        display: none;
    }
    
    .products-grid-home {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    
    .scroll-hint {
        bottom: 20px;
    }
    
    .products-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .promo-banner p {
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .hero-h1 {
        font-size: 28px;
    }
    
    .hero-p {
        font-size: 14px;
    }
    
    .hero-btns {
        flex-direction: column;
    }
    
    .btn-outline {
        margin-left: 0;
    }
    
    .products-grid-home {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    
    .product-card-img {
        height: 130px;
    }
    
    .product-card-name {
        font-size: 0.9rem;
    }
    
    .product-card-desc {
        font-size: 0.7rem;
    }
    
    .founder-frame {
        max-width: 280px;
    }
    
    .founder-tag {
        left: 8px;
        right: 8px;
        bottom: 8px;
    }
    
    .founder-tag-name {
        font-size: 0.7rem;
    }
}

@media (max-width: 380px) {
    .products-grid-home {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- SCRIPTS -->
<script>
// Particles
const canvas = document.getElementById('particles-canvas');
if (canvas) {
    const ctx = canvas.getContext('2d');
    let W, H, particles = [];
    
    function resize() {
        W = canvas.width = canvas.offsetWidth;
        H = canvas.height = canvas.offsetHeight;
    }
    resize();
    window.addEventListener('resize', resize);
    
    class Particle {
        constructor() { this.reset(); }
        reset() {
            this.x = Math.random() * W;
            this.y = Math.random() * H;
            this.size = Math.random() * 2 + 0.4;
            this.speedX = (Math.random() - 0.5) * 0.25;
            this.speedY = Math.random() * -0.35 - 0.1;
            this.opacity = Math.random() * 0.25 + 0.03;
            this.color = Math.random() > 0.5 ? '232,82,10' : '245,166,35';
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            this.opacity -= 0.0006;
            if (this.y < -10 || this.opacity <= 0) this.reset();
        }
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(${this.color},${this.opacity})`;
            ctx.fill();
        }
    }
    
    for (let i = 0; i < 50; i++) particles.push(new Particle());
    
    function animParticles() {
        ctx.clearRect(0, 0, W, H);
        particles.forEach(p => { p.update(); p.draw(); });
        requestAnimationFrame(animParticles);
    }
    animParticles();
}

// Compteur promo
function startPromoCountdown() {
    const el = document.getElementById('promoCountdown');
    if (!el) return;
    
    const now = new Date();
    const midnight = new Date(now);
    midnight.setHours(24, 0, 0, 0);
    let timeLeft = Math.floor((midnight - now) / 1000);
    
    function update() {
        const h = Math.floor(timeLeft / 3600);
        const m = Math.floor((timeLeft % 3600) / 60);
        const s = timeLeft % 60;
        el.textContent = `⏱️ Expire dans : ${h}h ${m.toString().padStart(2,'0')}m ${s.toString().padStart(2,'0')}s`;
        if (timeLeft > 0) timeLeft--; else clearInterval(interval);
    }
    update();
    const interval = setInterval(update, 1000);
}
startPromoCountdown();
</script>

<?php require_once 'includes/footer.php'; ?>