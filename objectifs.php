<?php
$pageTitle = "Notre Vision";
require_once 'includes/fonctions.php';
require_once 'includes/header.php';
?>

<!-- BANNIÈRE -->
<section class="page-banner">
    <div class="container">
        <div class="section-tag" style="justify-content:center;">Vision</div>
        <h1>Notre vision, nos objectifs</h1>
        <p>Construire un avenir plus sain, un jus à la fois</p>
    </div>
</section>

<!-- SECTION OBJECTIF PRINCIPAL -->
<section style="background: linear-gradient(160deg, var(--dark2), var(--dark3));">
    <div class="container">
        <div style="text-align:center; max-width: 800px; margin: 0 auto;">
            <div class="section-tag reveal" style="justify-content:center;">Objectif principal</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                Notre <em style="color:var(--orange);font-style:italic;">mission</em>
            </h2>
            
            <div class="reveal reveal-delay-2" style="
                background: rgba(232,82,10,0.06);
                border: 0.5px solid rgba(232,82,10,0.2);
                border-radius: 24px;
                padding: 48px 36px;
                margin-top: 32px;
                position: relative;
                overflow: hidden;
            ">
                <div style="
                    position: absolute;
                    top: -30px; left: -30px;
                    font-size: 120px;
                    color: rgba(232,82,10,0.04);
                    font-family: 'Playfair Display', serif;
                    font-weight: 900;
                ">🎯</div>
                
                <p style="
                    font-size: clamp(1rem, 1.8vw, 1.3rem);
                    line-height: 1.9;
                    color: rgba(253,246,236,0.8);
                    position: relative;
                    z-index: 1;
                    font-style: italic;
                ">
                    Produire et commercialiser des jus naturels 
                    <strong style="color:var(--orange);font-style:normal;">sans sucre ajouté</strong> 
                    et <strong style="color:var(--orange);font-style:normal;">sans conservateur</strong>, 
                    afin de réduire la consommation des jus gazeux qui nuisent considérablement au 
                    <strong style="color:var(--orange);font-style:normal;">bien-être de la population</strong>.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION OBJECTIFS SECONDAIRES -->
<section style="background: var(--dark);">
    <div class="container">
        <div style="text-align:center; margin-bottom: 48px;">
            <div class="section-tag reveal" style="justify-content:center;">Objectifs secondaires</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                Nos <em style="color:var(--orange);font-style:italic;">engagements</em>
            </h2>
        </div>
        
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:28px; max-width:900px; margin:0 auto;">
            <div class="stat-card reveal" style="grid-column: 1/-1;">
                <span style="font-size:2.5rem; margin-bottom:12px; display:block;">🗑️</span>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.3rem; color:var(--cream); margin-bottom:8px;">
                    Réduire le gaspillage
                </h3>
                <p style="color:rgba(253,246,236,0.45); font-size:0.9rem; line-height:1.7;">
                    Des tonnes de fruits et légumes pourrissent chaque jour dans les champs et les marchés. 
                    Nous transformons ces produits en jus délicieux, leur donnant une seconde vie et 
                    réduisant considérablement le gaspillage alimentaire au Cameroun.
                </p>
            </div>
            
            <div class="stat-card reveal reveal-delay-1">
                <span style="font-size:2.5rem; margin-bottom:12px; display:block;">⏱️</span>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.3rem; color:var(--cream); margin-bottom:8px;">
                    Conservation améliorée
                </h3>
                <p style="color:rgba(253,246,236,0.45); font-size:0.9rem; line-height:1.7;">
                    Grâce à notre expertise technique, nous développons des méthodes innovantes pour prolonger 
                    la durée de vie des fruits et légumes sans aucun conservateur artificiel.
                </p>
            </div>
            
            <div class="stat-card reveal reveal-delay-2">
                <span style="font-size:2.5rem; margin-bottom:12px; display:block;">🌍</span>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.3rem; color:var(--cream); margin-bottom:8px;">
                    Impact local
                </h3>
                <p style="color:rgba(253,246,236,0.45); font-size:0.9rem; line-height:1.7;">
                    En travaillant avec les producteurs locaux, nous créons des emplois et valorisons 
                    l'agriculture camerounaise.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION PERSPECTIVES -->
<section id="process" style="background: linear-gradient(160deg, var(--dark3), #0D1A05);">
    <div class="container">
        <div style="text-align:center; margin-bottom:64px;">
            <div class="section-tag reveal" style="justify-content:center;">Perspectives</div>
            <h2 class="section-title reveal reveal-delay-1" style="text-align:center;">
                L'avenir que nous<br><em style="color:var(--orange);font-style:italic">construisons</em>
            </h2>
        </div>
        
        <div class="process-steps" style="
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            margin-top: 20px;
            position: relative;
        ">
            <div class="process-step reveal" style="text-align:center; padding:0 20px; position:relative;">
                <div class="step-num" style="
                    width:80px; height:80px; border-radius:50%; background:var(--dark);
                    border:1px solid rgba(232,82,10,0.3); display:flex; align-items:center;
                    justify-content:center; margin:0 auto 24px; font-size:2rem;
                ">🍎</div>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); margin-bottom:8px;">
                    Fruits séchés
                </h3>
                <p style="font-size:0.8rem; color:rgba(253,246,236,0.4); line-height:1.6;">
                    Gamme de fruits et légumes séchés, snacks sains et nutritifs.
                </p>
            </div>
            
            <div class="process-step reveal reveal-delay-1" style="text-align:center; padding:0 20px;">
                <div class="step-num" style="
                    width:80px; height:80px; border-radius:50%; background:var(--dark);
                    border:1px solid rgba(232,82,10,0.3); display:flex; align-items:center;
                    justify-content:center; margin:0 auto 24px; font-size:2rem;
                ">🍷</div>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); margin-bottom:8px;">
                    Vins de fruits
                </h3>
                <p style="font-size:0.8rem; color:rgba(253,246,236,0.4); line-height:1.6;">
                    Vins artisanaux à base de fruits locaux, tradition revisitée.
                </p>
            </div>
            
            <div class="process-step reveal reveal-delay-2" style="text-align:center; padding:0 20px;">
                <div class="step-num" style="
                    width:80px; height:80px; border-radius:50%; background:var(--dark);
                    border:1px solid rgba(232,82,10,0.3); display:flex; align-items:center;
                    justify-content:center; margin:0 auto 24px; font-size:2rem;
                ">🍵</div>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); margin-bottom:8px;">
                    Thés naturels
                </h3>
                <p style="font-size:0.8rem; color:rgba(253,246,236,0.4); line-height:1.6;">
                    Infusions à base de légumes et plantes, bienfaisantes et savoureuses.
                </p>
            </div>
            
            <div class="process-step reveal reveal-delay-3" style="text-align:center; padding:0 20px;">
                <div class="step-num" style="
                    width:80px; height:80px; border-radius:50%; background:var(--dark);
                    border:1px solid rgba(232,82,10,0.3); display:flex; align-items:center;
                    justify-content:center; margin:0 auto 24px; font-size:2rem;
                ">🌍</div>
                <h3 style="font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); margin-bottom:8px;">
                    Expansion
                </h3>
                <p style="font-size:0.8rem; color:rgba(253,246,236,0.4); line-height:1.6;">
                    Distribution nationale et internationale de la marque Jovi's.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- SECTION CALL TO ACTION -->
<section style="text-align:center; padding:100px 0;">
    <div class="container">
        <div class="section-tag reveal" style="justify-content:center;">Rejoignez-nous</div>
        <h2 class="reveal reveal-delay-1" style="font-family:'Playfair Display',serif; font-size:clamp(28px,4vw,48px); font-weight:900; margin-bottom:16px;">
            Prêt à faire partie<br>du <em style="color:var(--orange);font-style:italic;">changement</em> ?
        </h2>
        <p class="reveal reveal-delay-2" style="color:rgba(253,246,236,0.4); margin-bottom:36px;">
            Chaque bouteille de Jovi's Juice est un pas vers une meilleure santé.
        </p>
        <a href="contact.php" class="btn btn-primary reveal reveal-delay-3" style="font-size:1rem; padding:16px 36px;">
            Nous contacter <i class="fas fa-arrow-right" style="margin-left:8px;"></i>
        </a>
    </div>
</section>

<style>
@media (max-width: 768px) {
  .process-steps {
    grid-template-columns: repeat(2, 1fr) !important;
    gap: 32px !important;
  }
}
@media (max-width: 480px) {
  .process-steps {
    grid-template-columns: 1fr !important;
  }
}
</style>

<?php require_once 'includes/footer.php'; ?>