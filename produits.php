<?php
$pageTitle = "Nos Produits";
require_once 'includes/db.php';
require_once 'includes/fonctions.php';

// Récupérer tous les produits actifs
$stmt = $pdo->query("SELECT * FROM produits WHERE actif = 1 ORDER BY en_avant DESC, created_at DESC");
$produits = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<!-- BANNIÈRE -->
<section class="page-banner">
    <div class="container">
        <div class="section-tag" style="justify-content:center;">Catalogue</div>
        <h1>Jovi's Juice — Nos Produits</h1>
        <p>Des jus 100% naturels, sans compromis sur la qualité</p>
    </div>
</section>

<!-- SECTION PRODUITS -->
<section id="products" style="background: var(--dark); padding: 60px 0;">
    <div class="container">
        <?php if (empty($produits)): ?>
            <div style="text-align:center; padding:60px 20px;">
                <div style="font-size:4rem; opacity:0.15; margin-bottom:20px;">📦</div>
                <h3 style="font-family:'Playfair Display',serif; color:var(--cream); font-size:1.5rem;">Pas encore de produits</h3>
                <p style="color:rgba(253,246,236,0.4);">Nos produits seront bientôt disponibles. Revenez nous voir !</p>
                <a href="contact.php" class="btn-main" style="margin-top:16px; display:inline-block;">Nous contacter</a>
            </div>
        <?php else: ?>
            
            <!-- FILTRES -->
            <div style="text-align:center; margin-bottom:40px;">
                <button class="filter-btn active" data-filter="all">Tous</button>
                <button class="filter-btn" data-filter="jus">🧃 Jus</button>
                <button class="filter-btn" data-filter="fruits_seches">🍎 Fruits séchés</button>
                <button class="filter-btn" data-filter="vin">🍷 Vin</button>
                <button class="filter-btn" data-filter="the">🍵 Thé</button>
            </div>
            
            <!-- GRILLE PRODUITS (identique à l'index) -->
            <div class="products-grid-home" id="productsGrid">
                <?php foreach ($produits as $produit): ?>
                <div class="product-card-home" data-category="<?= e($produit['categorie']) ?>">
                    <div class="product-card-img">
                        <img src="uploads/<?= e($produit['image']) ?>" 
                             alt="<?= e($produit['nom']) ?> - Jovi's Juice"
                             onerror="this.src='assets/images/default-product.jpg'">
                        <?php if ($produit['en_avant']): ?>
                            <span class="product-badge-home">⭐ Populaire</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-card-body">
                        <h4 class="product-card-name"><?= e($produit['nom']) ?></h4>
                        <p class="product-card-desc"><?= e(tronquer($produit['description'], 100)) ?></p>
                        
                        <?php if (!empty($produit['ingredients'])): ?>
                            <p style="font-size:0.72rem; color:rgba(253,246,236,0.3); margin-bottom:6px;">
                                🍎 <?= e(tronquer($produit['ingredients'], 60)) ?>
                            </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($produit['bienfaits'])): ?>
                            <p style="font-size:0.72rem; color:var(--gold); margin-bottom:10px;">
                                💚 <?= e(tronquer($produit['bienfaits'], 60)) ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="product-card-footer">
                            <span class="product-card-price"><?= e($produit['prix']) ?></span>
                            <span class="product-card-qty"><?= e($produit['quantite']) ?></span>
                        </div>
                        
                        <button class="btn-ajouter-panier" 
                                data-nom="<?= e($produit['nom']) ?>" 
                                data-prix="<?= e($produit['prix']) ?>" 
                                data-quantite="<?= e($produit['quantite']) ?>"
                                onclick="miniPanier.ajouterProduit('<?= e(addslashes($produit['nom'])) ?>', '<?= e(addslashes($produit['prix'])) ?>', '<?= e(addslashes($produit['quantite'])) ?>')">
                            <i class="fas fa-cart-plus"></i> Ajouter au panier
                        </button>
                        
                        <a href="https://wa.me/237698638227?text=Bonjour%20O'CÉANT%20!%20👋🏾%0AJe%20suis%20intéressé(e)%20par%20:*<?= urlencode($produit['nom']) ?>*%0APrix:%20<?= urlencode($produit['prix']) ?>%0AVolume:%20<?= urlencode($produit['quantite']) ?>%0A%0AMerci%20de%20me%20donner%20plus%20d'informations.%20🙏🏾"
                           target="_blank"
                           class="btn-commande-directe">
                            <i class="fab fa-whatsapp"></i> Commander directement
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
        <?php endif; ?>
    </div>
</section>

<!-- SECTION PROCESS -->
<section id="process" style="background: linear-gradient(160deg, var(--dark3), #0D1A05); padding: 80px 0;">
    <div class="container">
        <div style="text-align:center; margin-bottom:48px;">
            <div class="section-tag reveal" style="justify-content:center;">Notre processus</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                De la nature à<br><em style="color:var(--orange);font-style:italic">votre verre</em>
            </h2>
        </div>
        
        <div class="features-grid">
            <div class="feature-card reveal">
                <div style="font-size:2.5rem; margin-bottom:12px;">🌿</div>
                <h3 style="font-size:1rem;">Sélection</h3>
                <p style="font-size:0.8rem;">Meilleurs fruits frais locaux, cueillis à maturité optimale.</p>
            </div>
            <div class="feature-card reveal reveal-delay-1">
                <div style="font-size:2.5rem; margin-bottom:12px;">🧼</div>
                <h3 style="font-size:1rem;">Nettoyage</h3>
                <p style="font-size:0.8rem;">Normes strictes d'hygiène alimentaire pour chaque fruit.</p>
            </div>
            <div class="feature-card reveal reveal-delay-2">
                <div style="font-size:2.5rem; margin-bottom:12px;">⚙️</div>
                <h3 style="font-size:1rem;">Transformation</h3>
                <p style="font-size:0.8rem;">Pressage artisanal, sans additif ni sucre ajouté.</p>
            </div>
            <div class="feature-card reveal reveal-delay-3">
                <div style="font-size:2.5rem; margin-bottom:12px;">🍾</div>
                <h3 style="font-size:1rem;">Embouteillage</h3>
                <p style="font-size:0.8rem;">Mise en bouteille soignée, prête à être livrée.</p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION CALL TO ACTION -->
<section style="text-align:center; padding: 80px 0; background:var(--dark);">
    <div class="container">
        <h2 class="reveal" style="font-family:'Playfair Display',serif; font-size:clamp(24px,3vw,38px); font-weight:900; margin-bottom:16px; color:var(--cream);">
            Envie de <em style="color:var(--orange);font-style:italic;">commander</em> ?
        </h2>
        <p class="reveal reveal-delay-1" style="color:rgba(253,246,236,0.45); margin-bottom:28px; max-width:450px; margin-left:auto; margin-right:auto;">
            Contactez-nous directement sur WhatsApp ou remplissez votre panier
        </p>
        <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
            <a href="https://wa.me/237698638227" target="_blank" class="btn-main reveal reveal-delay-2" style="background:#25D366;">
                <i class="fab fa-whatsapp"></i> Commander sur WhatsApp
            </a>
            <a href="contact.php" class="btn-outline reveal reveal-delay-3">Formulaire de contact</a>
        </div>
    </div>
</section>

<style>
/* ============================================
   STYLES SPÉCIFIQUES À LA PAGE PRODUITS
   ============================================ */

/* Grille produits (identique à l'index) */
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
}

/* Bouton ajouter au panier */
.btn-ajouter-panier {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 10px 16px;
    background: rgba(232,82,10,0.12);
    color: var(--orange);
    border: 0.5px solid rgba(232,82,10,0.25);
    border-radius: 25px;
    cursor: pointer;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s;
    margin-bottom: 8px;
    font-family: 'Outfit', sans-serif;
}

.btn-ajouter-panier:hover {
    background: var(--orange);
    color: var(--cream);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(232,82,10,0.3);
}

/* Bouton commander direct */
.btn-commande-directe {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 100%;
    padding: 10px 16px;
    background: #25D366;
    color: white;
    border-radius: 25px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s;
    font-family: 'Outfit', sans-serif;
}

.btn-commande-directe:hover {
    background: #128C7E;
    transform: translateY(-2px);
    color: white;
    box-shadow: 0 8px 20px rgba(37,211,102,0.3);
}

/* Filtres */
.filter-btn {
    background: transparent;
    color: rgba(253,246,236,0.4);
    border: 1px solid rgba(232,82,10,0.2);
    margin: 4px;
    padding: 8px 18px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.78rem;
    letter-spacing: 1px;
    transition: all 0.3s;
    font-family: 'Outfit', sans-serif;
}

.filter-btn.active,
.filter-btn:hover {
    background: var(--orange);
    color: var(--cream);
    border-color: var(--orange);
}

/* Boutons */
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

/* Bannière page */
.page-banner {
    background: linear-gradient(135deg, var(--dark2), #0A1A05);
    padding: 70px 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.page-banner::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 500px;
    height: 500px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(232,82,10,0.06), transparent 70%);
    pointer-events: none;
}

.page-banner h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(28px, 5vw, 52px);
    font-weight: 900;
    color: var(--cream);
    position: relative;
    z-index: 1;
}

.page-banner p {
    color: rgba(253,246,236,0.4);
    position: relative;
    z-index: 1;
    font-size: 0.95rem;
}

/* Responsive */
@media (max-width: 768px) {
    .products-grid-home {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 14px;
    }
    
    .product-card-img {
        height: 150px;
    }
    
    .product-card-body {
        padding: 12px;
    }
    
    .product-card-name {
        font-size: 0.95rem;
    }
    
    .product-card-desc {
        font-size: 0.72rem;
    }
    
    .page-banner {
        padding: 50px 16px;
    }
}

@media (max-width: 480px) {
    .products-grid-home {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }
    
    .product-card-img {
        height: 120px;
    }
    
    .product-card-name {
        font-size: 0.85rem;
    }
    
    .product-card-price {
        font-size: 0.95rem;
    }
    
    .btn-ajouter-panier,
    .btn-commande-directe {
        font-size: 0.7rem;
        padding: 8px 12px;
    }
    
    .filter-btn {
        padding: 6px 12px;
        font-size: 0.68rem;
    }
}

@media (max-width: 380px) {
    .products-grid-home {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Script de filtrage -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const products = document.querySelectorAll('.product-card-home');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            
            products.forEach(product => {
                const category = product.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    product.style.display = 'block';
                    product.style.animation = 'fadeIn 0.4s ease';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    });
});

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</script>

<?php require_once 'includes/footer.php'; ?>