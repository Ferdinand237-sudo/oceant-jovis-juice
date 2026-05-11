<?php
$pageTitle = "À propos";
require_once 'includes/db.php';
require_once 'includes/fonctions.php';
require_once 'includes/header.php';
?>

<!-- BANNIÈRE DE PAGE -->
<section class="page-banner">
    <div class="container">
        <div class="section-tag" style="justify-content:center;">Découvrez</div>
        <h1>L'histoire d'O'CÉANT</h1>
        <p>Une passion, une vision, un engagement pour la santé</p>
    </div>
</section>

<!-- SECTION FONDATRICE -->
<section style="background: linear-gradient(160deg, var(--dark3) 0%, #0D1A05 100%); padding: 80px 0;">
    <div class="container">
        <div class="founder-grid">
            <!-- Image fondatrice -->
            <div class="founder-visual reveal">
                <div class="founder-accent"></div>
                <div class="founder-frame">
                    <!-- BALISE IMAGE POUR LA PHOTO -->
                    <img src="assets/images/mme-nkoumou.jpeg" 
                         alt="Mme NKOUmou NJALA ALEXIS JOSIANE - Fondatrice d'O'CÉANT"
                         class="founder-photo"
                         onerror="this.style.display='none'; this.parentNode.querySelector('.founder-placeholder').style.display='flex';">
                    <div class="founder-placeholder" style="display:none;">👩🏾‍🔬</div>
                    
                </div>
            </div>
            
            <!-- Texte fondatrice -->
            <div class="founder-right">
                <div class="section-tag reveal">La fondatrice</div>
                <h2 class="founder-title reveal reveal-delay-1">
                    Une ingénieure<br>au service de la<br><em>vie naturelle</em>
                </h2>
                <p class="founder-p reveal reveal-delay-2">
                    <strong style="color:var(--orange);">Ingénieur de conception des Industries AgroAlimentaires</strong>, 
                    <strong>Mme NKOUmou NJALA ALEXIS JOSIANE</strong> incarne 
                    l'excellence et la passion de la transformation agroalimentaire au Cameroun.
                </p>
                <p class="founder-p reveal reveal-delay-3">
                    Diplômée et forte d'une expertise pointue, elle a fondé 
                    <strong style="color:var(--orange);">O'CÉANT</strong> en 2023 
                    avec une vision claire : transformer les richesses naturelles du Cameroun 
                    en produits sains et accessibles à tous, sous la marque 
                    <strong style="color:var(--gold);">Jovi's Juice</strong>.
                </p>
                <p class="founder-p reveal reveal-delay-3">
                    Face au constat alarmant du gaspillage des fruits et légumes dans les champs 
                    et marchés, et de la consommation excessive de boissons gazeuses industrielles, 
                    elle a décidé d'agir concrètement pour la santé publique.
                </p>
                <div class="founder-credentials reveal reveal-delay-4">
                    <div class="cred"><div class="cred-dot"></div>Ingénieure Agroalimentaire</div>
                    <div class="cred"><div class="cred-dot"></div>Entrepreneure</div>
                    <div class="cred"><div class="cred-dot"></div>Promotrice O'CÉANT</div>
                    <div class="cred"><div class="cred-dot"></div>Fondé en 2023 · Kribi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION L'ENTREPRISE -->
<section style="background: var(--dark2); padding: 80px 0;">
    <div class="container">
        <div style="text-align:center; margin-bottom:48px;">
            <div class="section-tag reveal" style="justify-content:center;">L'entreprise</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                O'CÉANT,<br><em style="color:var(--orange);font-style:italic">c'est quoi ?</em>
            </h2>
            <p class="reveal reveal-delay-2" style="color:rgba(253,246,236,0.45); max-width:500px; margin:0 auto;">
                Une entreprise jeune, dynamique et engagée pour votre santé
            </p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">🏢</div>
                <h3>Créée en 2023</h3>
                <p>Établissement formellement enregistré, spécialisé dans la transformation agroalimentaire des fruits et légumes frais du Cameroun.</p>
            </div>
            
            <div class="feature-card reveal reveal-delay-1">
                <div class="feature-icon">™️</div>
                <h3>Marque Jovi's Juice</h3>
                <p>Une marque qui incarne la qualité, la naturalité et le goût authentique. Des jus purs, sans compromis.</p>
            </div>
            
            <div class="feature-card reveal reveal-delay-2">
                <div class="feature-icon">👩🏾‍🍳</div>
                <h3>Direction experte</h3>
                <p>Sous la supervision directe de notre fondatrice ingénieure, chaque étape de production respecte les normes les plus strictes.</p>
            </div>
            
            <div class="feature-card reveal reveal-delay-3">
                <div class="feature-icon">💚</div>
                <h3>Impact positif</h3>
                <p>Nous luttons contre le gaspillage alimentaire, soutenons les producteurs locaux et offrons une alternative saine aux boissons industrielles.</p>
            </div>
        </div>
        
        <!-- Stats -->
        <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:14px; margin-top:48px;">
            <div class="stat-item reveal">
                <span class="stat-number">2023</span>
                <span class="stat-label">Année de création</span>
            </div>
            <div class="stat-item reveal reveal-delay-1">
                <span class="stat-number">100<span style="font-size:0.5em;">%</span></span>
                <span class="stat-label">Naturel & Pur</span>
            </div>
            <div class="stat-item reveal reveal-delay-2">
                <span class="stat-number">0<span style="font-size:0.5em;">g</span></span>
                <span class="stat-label">Sucre ajouté</span>
            </div>
            <div class="stat-item reveal reveal-delay-3">
                <span class="stat-number">🇨🇲</span>
                <span class="stat-label">Production locale</span>
            </div>
        </div>
    </div>
</section>

<!-- SECTION MISSION -->
<section id="mission" style="background: linear-gradient(160deg, var(--dark3) 0%, #0D1A05 100%); padding: 100px 0; text-align: center; position: relative; overflow: hidden;">
    <div class="mission-bg-text">MISSION</div>
    <div class="container" style="position: relative; z-index: 1;">
        <div class="section-tag reveal" style="justify-content:center; margin-bottom: 24px;">Notre raison d'être</div>
        
        <blockquote class="mission-quote reveal reveal-delay-1">
            "Produire et commercialiser des jus naturels 
            <strong style="color:var(--orange);font-style:normal;">sans sucre, sans conservateur</strong>, 
            afin de réduire la consommation des boissons gazeuses qui nuisent considérablement au 
            <strong style="color:var(--orange);font-style:normal;">bien-être de la population</strong>."
        </blockquote>
        
        <div class="mission-attrs reveal reveal-delay-2">
            <div class="mission-attr">
                <div class="mission-attr-icon">🌱</div>
                <div class="mission-attr-title">Zéro gaspillage</div>
                <div class="mission-attr-desc">Valoriser les fruits qui pourrissent<br>dans les champs et marchés</div>
            </div>
            <div class="mission-attr-separator"></div>
            <div class="mission-attr">
                <div class="mission-attr-icon">💪</div>
                <div class="mission-attr-title">Santé publique</div>
                <div class="mission-attr-desc">Offrir une alternative saine<br>aux boissons industrielles</div>
            </div>
            <div class="mission-attr-separator"></div>
            <div class="mission-attr">
                <div class="mission-attr-icon">🇨🇲</div>
                <div class="mission-attr-title">Made in Cameroun</div>
                <div class="mission-attr-desc">Valoriser les richesses<br>naturelles locales</div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION CALL TO ACTION -->
<section style="text-align:center; padding:80px 0; background:var(--dark2);">
    <div class="container">
        <h2 class="reveal" style="font-family:'Playfair Display',serif; font-size:clamp(24px,3vw,38px); font-weight:900; margin-bottom:16px; color:var(--cream);">
            Envie d'en savoir plus ?
        </h2>
        <p class="reveal reveal-delay-1" style="color:rgba(253,246,236,0.45); margin-bottom:28px;">
            Découvrez nos produits ou contactez-nous directement
        </p>
        <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
            <a href="produits.php" class="btn-main reveal reveal-delay-2">Voir nos produits</a>
            <a href="contact.php" class="btn-outline reveal reveal-delay-3">Nous contacter</a>
        </div>
    </div>
</section>

<style>
/* ============================================
   STYLES SPÉCIFIQUES À LA PAGE À PROPOS
   ============================================ */

/* --- BANNIÈRE --- */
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
    z-index: 2;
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
    z-index: 1;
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

/* --- STATS --- */
.stat-item {
    text-align: center;
    padding: 20px 12px;
    background: rgba(232,82,10,0.05);
    border-radius: 14px;
    border: 0.5px solid rgba(232,82,10,0.1);
}

.stat-number {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 900;
    color: var(--orange);
    display: block;
    line-height: 1;
}

.stat-label {
    font-size: 0.68rem;
    color: rgba(253,246,236,0.3);
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-top: 4px;
    display: block;
}

/* --- MISSION --- */
.mission-bg-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-family: 'Playfair Display', serif;
    font-size: clamp(120px, 20vw, 220px);
    font-weight: 900;
    color: rgba(232,82,10,0.025);
    white-space: nowrap;
    pointer-events: none;
    letter-spacing: -8px;
}

.mission-quote {
    font-family: 'Playfair Display', serif;
    font-size: clamp(18px, 2.5vw, 28px);
    font-style: italic;
    line-height: 1.7;
    max-width: 750px;
    margin: 0 auto 48px;
    color: rgba(253,246,236,0.8);
}

.mission-attrs {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 32px;
    flex-wrap: wrap;
}

.mission-attr {
    text-align: center;
    min-width: 140px;
}

.mission-attr-icon {
    font-size: 2rem;
    margin-bottom: 8px;
}

.mission-attr-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--orange);
    margin-bottom: 4px;
}

.mission-attr-desc {
    font-size: 0.78rem;
    color: rgba(253,246,236,0.3);
    line-height: 1.5;
}

.mission-attr-separator {
    width: 1px;
    height: 50px;
    background: rgba(232,82,10,0.12);
}

/* --- BOUTONS --- */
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

/* --- RESPONSIVE --- */
@media (max-width: 1024px) {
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
    .mission-attrs {
        gap: 20px;
    }
    
    .mission-attr-separator {
        display: none;
    }
    
    .page-banner {
        padding: 50px 16px;
    }
    
    .founder-frame {
        max-width: 300px;
    }
    
    .founder-tag {
        left: 8px;
        right: 8px;
        bottom: 8px;
    }
    
    .founder-tag-name {
        font-size: 0.72rem;
    }
    
    .stat-number {
        font-size: 1.4rem;
    }
}

@media (max-width: 480px) {
    .founder-grid {
        gap: 28px;
    }
    
    .founder-frame {
        max-width: 250px;
    }
    
    .founder-title {
        font-size: 22px;
    }
    
    .founder-p {
        font-size: 0.82rem;
    }
    
    .founder-credentials {
        gap: 8px;
    }
    
    .cred {
        font-size: 0.7rem;
    }
    
    .mission-quote {
        font-size: 16px;
    }
    
    .mission-bg-text {
        font-size: 80px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>