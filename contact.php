<?php
$pageTitle = "Contact";
require_once 'includes/db.php';
require_once 'includes/fonctions.php';

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($nom)) $errors['nom'] = 'Le nom est requis.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Un email valide est requis.';
    if (empty($message)) $errors['message'] = 'Le message est requis.';
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (nom, email, telephone, sujet, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $telephone, $sujet, $message]);
            $success = true;
        } catch (PDOException $e) {
            $errors['general'] = 'Erreur lors de l\'envoi. Veuillez réessayer.';
            error_log("Erreur contact: " . $e->getMessage());
        }
    }
}

require_once 'includes/header.php';
?>

<!-- BANNIÈRE -->
<section class="page-banner">
    <div class="container">
        <div class="section-tag" style="justify-content:center;">Contact</div>
        <h1>Parlons ensemble</h1>
        <p>Nous sommes à votre écoute</p>
    </div>
</section>

<!-- SECTION CONTACT -->
<section id="contact" style="background: var(--dark);">
    <div class="container">
        <?php if ($success): ?>
            <div style="text-align:center; padding:60px 20px; max-width:500px; margin:0 auto;">
                <div style="font-size:4rem; margin-bottom:20px;">✅</div>
                <h2 style="font-family:'Playfair Display',serif; font-size:2rem; margin-bottom:12px; color:var(--cream);">
                    Message envoyé !
                </h2>
                <p style="color:rgba(253,246,236,0.5); margin-bottom:28px;">
                    Merci <strong><?= e($nom) ?></strong>, nous vous répondrons dans les plus brefs délais.
                </p>
                <a href="index.php" class="btn btn-primary">Retour à l'accueil</a>
            </div>
        <?php else: ?>
        
        <div class="contact-grid">
            <!-- Infos contact -->
            <div class="reveal">
                <div class="section-tag">Nos coordonnées</div>
                <h2 style="font-family:'Playfair Display',serif; font-size:clamp(24px,3vw,36px); font-weight:900; margin-bottom:20px; color:var(--cream);">
                    Restons<br><em style="color:var(--orange);font-style:italic;">connectés</em>
                </h2>
                <p style="color:rgba(253,246,236,0.45); margin-bottom:32px;">
                    N'hésitez pas à nous contacter pour toute question, commande ou collaboration.
                </p>
                
                <div class="contact-cards" style="display:flex; flex-direction:column; gap:14px;">
                    <a href="tel:+237698638227" class="contact-card" style="
                        display:flex; align-items:center; gap:14px;
                        background:rgba(232,82,10,0.05); border:0.5px solid rgba(232,82,10,0.15);
                        border-radius:16px; padding:18px 20px; text-decoration:none; color:var(--cream);
                        transition:all 0.3s;
                    ">
                        <div style="font-size:1.5rem;">📞</div>
                        <div>
                            <div style="font-size:0.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold);">Téléphone</div>
                            <div style="font-weight:500;">+237 698 638 227</div>
                        </div>
                    </a>
                    
                    <a href="https://wa.me/237698638227" target="_blank" class="contact-card" style="
                        display:flex; align-items:center; gap:14px;
                        background:rgba(37,211,102,0.08); border:0.5px solid rgba(37,211,102,0.2);
                        border-radius:16px; padding:18px 20px; text-decoration:none; color:var(--cream);
                        transition:all 0.3s;
                    ">
                        <div style="font-size:1.5rem;">💬</div>
                        <div>
                            <div style="font-size:0.65rem; letter-spacing:2px; text-transform:uppercase; color:#25D366;">WhatsApp</div>
                            <div style="font-weight:500;">Discuter maintenant</div>
                        </div>
                    </a>
                    
                    <a href="mailto:nkoumounjalaalexisjosiane@gmail.com" class="contact-card" style="
                        display:flex; align-items:center; gap:14px;
                        background:rgba(232,82,10,0.05); border:0.5px solid rgba(232,82,10,0.15);
                        border-radius:16px; padding:18px 20px; text-decoration:none; color:var(--cream);
                        transition:all 0.3s;
                    ">
                        <div style="font-size:1.5rem;">✉️</div>
                        <div>
                            <div style="font-size:0.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold);">Email</div>
                            <div style="font-weight:500; font-size:0.85rem;">nkoumounjalaalexisjosiane@gmail.com</div>
                        </div>
                    </a>
                    
                    <div class="contact-card" style="
                        display:flex; align-items:center; gap:14px;
                        background:rgba(232,82,10,0.05); border:0.5px solid rgba(232,82,10,0.15);
                        border-radius:16px; padding:18px 20px; color:var(--cream);
                    ">
                        <div style="font-size:1.5rem;">📍</div>
                        <div>
                            <div style="font-size:0.65rem; letter-spacing:2px; text-transform:uppercase; color:var(--gold);">Adresse</div>
                            <div style="font-weight:500;">Mboamanga, Kribi — Sud Cameroun</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire -->
            <div class="reveal reveal-delay-1">
                <div class="section-tag">Envoyez-nous un message</div>
                <h2 style="font-family:'Playfair Display',serif; font-size:clamp(24px,3vw,36px); font-weight:900; margin-bottom:24px; color:var(--cream);">
                    Votre <em style="color:var(--orange);font-style:italic;">message</em>
                </h2>
                
                <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-error"><?= $errors['general'] ?></div>
                <?php endif; ?>
                
                <form method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="nom">Nom complet *</label>
                        <input type="text" id="nom" name="nom" class="form-control" 
                               value="<?= e($_POST['nom'] ?? '') ?>" placeholder="Votre nom">
                        <?php if (isset($errors['nom'])): ?>
                            <small style="color:#EF4444;"><?= $errors['nom'] ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" 
                               value="<?= e($_POST['email'] ?? '') ?>" placeholder="votre@email.com">
                        <?php if (isset($errors['email'])): ?>
                            <small style="color:#EF4444;"><?= $errors['email'] ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="telephone">Téléphone</label>
                        <input type="tel" id="telephone" name="telephone" class="form-control" 
                               value="<?= e($_POST['telephone'] ?? '') ?>" placeholder="+237 XXX XXX XXX">
                    </div>
                    
                    <div class="form-group">
                        <label for="sujet">Sujet</label>
                        <input type="text" id="sujet" name="sujet" class="form-control" 
                               value="<?= e($_POST['sujet'] ?? '') ?>" placeholder="Sujet de votre message">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" class="form-control" 
                                  placeholder="Votre message..."><?= e($_POST['message'] ?? '') ?></textarea>
                        <?php if (isset($errors['message'])): ?>
                            <small style="color:#EF4444;"><?= $errors['message'] ?></small>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                        <i class="fas fa-paper-plane"></i> Envoyer le message
                    </button>
                </form>
            </div>
        </div>
        
        <?php endif; ?>
    </div>
</section>

<style>
.contact-card:hover {
    background: rgba(232,82,10,0.1) !important;
    border-color: rgba(232,82,10,0.4) !important;
    transform: translateY(-2px);
}

@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>