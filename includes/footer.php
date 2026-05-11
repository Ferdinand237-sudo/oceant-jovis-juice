<?php if (!isset($isAdmin)): ?>
<!-- FOOTER SITE PUBLIC -->
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>O'CÉANT</h3>
                <p><strong>Jovi's Juice</strong> — La nature dans votre verre !</p>
                <p>Entreprise de transformation agroalimentaire spécialisée dans la production de jus 100% naturels, sans sucre ajouté et sans conservateur.</p>
                <p style="margin-top:12px;">
                    <strong>Mme NKOUmou NJALA ALEXIS JOSIANE</strong><br>
                    <small>Ingénieur de conception des Industries AgroAlimentaires<br>Entrepreneure & Promotrice de l'Ets O'CÉANT</small>
                </p>
            </div>
            
            <div class="footer-col">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="a-propos.php">À propos</a></li>
                    <li><a href="produits.php">Nos produits</a></li>
                    <li><a href="objectifs.php">Notre vision</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Nos engagements</h3>
                <ul>
                    <li>🍃 100% Naturel</li>
                    <li>🚫 Sans sucre ajouté</li>
                    <li>🧪 Sans conservateur</li>
                    <li>🇨🇲 Production locale</li>
                    <li>♻️ Lutte anti-gaspillage</li>
                    <li>💚 Pour votre santé</li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Contact</h3>
                <p><i class="fas fa-phone"></i> +237 698 638 227</p>
                <p><i class="fas fa-envelope"></i> nkoumounjalaalexisjosiane@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> Mboamanga, Kribi — Cameroun</p>
                <p><i class="fas fa-clock"></i> Lun - Sam : 8h00 - 18h00</p>
                
                <a href="https://wa.me/237698638227?text=Bonjour%20O'CÉANT%20!%20👋🏾%20Je%20souhaite%20passer%20une%20commande." 
                   target="_blank" 
                   style="display:inline-flex; align-items:center; gap:8px; background:#25D366; color:white; 
                          padding:10px 18px; border-radius:25px; text-decoration:none; font-weight:500;
                          font-size:0.85rem; margin-top:12px; transition:all 0.3s;">
                    <i class="fab fa-whatsapp"></i> Commander WhatsApp
                </a>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> O'CÉANT — Jovi's Juice. Tous droits réservés.</p>
            <p style="margin-top:4px;">
                <span style="font-style:italic;">"La nature dans chaque goutte."</span> | 
                <a href="admin/login.php" style="color:rgba(253,246,236,0.15); text-decoration:none;">Admin</a>
            </p>
        </div>
    </div>
</footer>

<!-- BOUTON WHATSAPP FLOTTANT -->
<a href="https://wa.me/237698638227?text=Bonjour%20O'CÉANT%20!%20👋🏾%20J'ai%20une%20question..." 
   class="whatsapp-float" 
   target="_blank"
   title="Discuter sur WhatsApp"
   aria-label="WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<?php else: ?>
<!-- FOOTER ADMIN -->
<footer style="text-align:center; padding:20px; background:var(--dark2); margin-top:40px; border-top:0.5px solid rgba(232,82,10,0.12);">
    <p style="margin:0; color:rgba(253,246,236,0.25); font-size:0.8rem;">
        &copy; <?= date('Y') ?> O'CÉANT — Panneau d'administration | 
        <a href="../index.php" style="color:var(--orange); text-decoration:none;">Voir le site</a>
    </p>
</footer>
<?php endif; ?>

<!-- Scripts -->
<script src="<?= isset($isAdmin) ? '../' : '' ?>assets/js/script.js"></script>

<?php if (!isset($isAdmin)): ?>
<!-- Script du mini-panier -->
<script src="<?= isset($isAdmin) ? '../' : '' ?>assets/js/panier.js"></script>
<?php endif; ?>

</body>
</html>