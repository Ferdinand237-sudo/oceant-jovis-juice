<?php
$isAdmin = true;
$pageTitle = "Tableau de bord";
require_once '../includes/db.php';
require_once '../includes/fonctions.php';
requireAdmin();

// Statistiques
$nbProduits = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$nbProduitsActifs = $pdo->query("SELECT COUNT(*) FROM produits WHERE actif = 1")->fetchColumn();
$nbMessages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$nbMessagesNonLus = $pdo->query("SELECT COUNT(*) FROM messages WHERE lu = 0")->fetchColumn();

// Derniers messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC LIMIT 5");
$derniersMessages = $stmt->fetchAll();

// Derniers produits
$stmt = $pdo->query("SELECT * FROM produits ORDER BY created_at DESC LIMIT 5");
$derniersProduits = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div style="padding: 30px 0; min-height: 80vh;">
    <div class="container">
        <!-- En-tête -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 36px; flex-wrap: wrap; gap: 16px;">
            <div>
                <div class="section-tag">Administration</div>
                <h1 style="font-family:'Playfair Display',serif; font-size:2rem; font-weight:900; color:var(--cream); margin:0;">
                    Tableau de bord
                </h1>
                <p style="color:rgba(253,246,236,0.4); margin:4px 0 0 0; font-size:0.85rem;">
                    Bienvenue, <strong style="color:var(--orange);"><?= e($_SESSION['admin_username']) ?></strong>
                </p>
            </div>
            <a href="produits.php?action=ajouter" class="btn-main" style="text-decoration:none;">
                <i class="fas fa-plus"></i> Nouveau produit
            </a>
        </div>
        
        <!-- Statistiques -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="number"><?= $nbProduits ?></div>
                <div class="label">Produits totaux</div>
            </div>
            
            <div class="stat-card">
                <div class="number" style="color: var(--green2);"><?= $nbProduitsActifs ?></div>
                <div class="label">Produits actifs</div>
            </div>
            
            <div class="stat-card">
                <div class="number"><?= $nbMessages ?></div>
                <div class="label">Messages reçus</div>
            </div>
            
            <div class="stat-card">
                <div class="number" style="color: <?= $nbMessagesNonLus > 0 ? 'var(--orange)' : 'var(--green2)' ?>;">
                    <?= $nbMessagesNonLus ?>
                </div>
                <div class="label">Non lus</div>
            </div>
        </div>
        
        <!-- Grille contenu -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
            <!-- Derniers messages -->
            <div style="background: var(--dark2); border-radius: 20px; border: 0.5px solid rgba(232,82,10,0.1); padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); margin:0;">
                        <i class="fas fa-envelope" style="color:var(--orange); margin-right:8px;"></i> Derniers messages
                    </h3>
                    <a href="messages.php" style="color:var(--gold); text-decoration:none; font-size:0.8rem; font-weight:500;">Voir tout →</a>
                </div>
                
                <?php if (empty($derniersMessages)): ?>
                    <p style="color:rgba(253,246,236,0.3); text-align:center; padding:30px 0;">Aucun message</p>
                <?php else: ?>
                    <?php foreach ($derniersMessages as $msg): ?>
                        <div style="padding: 12px 0; border-bottom: 0.5px solid rgba(232,82,10,0.06); 
                                    <?= !$msg['lu'] ? 'background: rgba(232,82,10,0.04); margin: 0 -24px; padding: 12px 24px;' : '' ?>">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <strong style="color:var(--cream); font-size:0.85rem;"><?= e($msg['nom']) ?></strong>
                                    <small style="color:rgba(253,246,236,0.3); margin-left: 8px; font-size:0.7rem;">
                                        <?= date('d/m/Y H:i', strtotime($msg['date_envoi'])) ?>
                                    </small>
                                </div>
                                <?php if (!$msg['lu']): ?>
                                    <span style="background: var(--orange); color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.65rem;">Nouveau</span>
                                <?php endif; ?>
                            </div>
                            <p style="margin: 4px 0 0 0; font-size: 0.8rem; color: rgba(253,246,236,0.4);">
                                <?= e(tronquer($msg['message'], 70)) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Derniers produits -->
            <div style="background: var(--dark2); border-radius: 20px; border: 0.5px solid rgba(232,82,10,0.1); padding: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="font-family:'Playfair Display',serif; font-size:1.1rem; color:var(--cream); margin:0;">
                        <i class="fas fa-box" style="color:var(--orange); margin-right:8px;"></i> Derniers produits
                    </h3>
                    <a href="produits.php" style="color:var(--gold); text-decoration:none; font-size:0.8rem; font-weight:500;">Gérer →</a>
                </div>
                
                <?php if (empty($derniersProduits)): ?>
                    <p style="color:rgba(253,246,236,0.3); text-align:center; padding:30px 0;">Aucun produit</p>
                <?php else: ?>
                    <table style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(232,82,10,0.1);">
                                <th style="text-align:left; padding:8px 4px; font-size:0.65rem; color:var(--gold); letter-spacing:1px; text-transform:uppercase; font-weight:400;">Produit</th>
                                <th style="text-align:left; padding:8px 4px; font-size:0.65rem; color:var(--gold); letter-spacing:1px; text-transform:uppercase; font-weight:400;">Prix</th>
                                <th style="text-align:left; padding:8px 4px; font-size:0.65rem; color:var(--gold); letter-spacing:1px; text-transform:uppercase; font-weight:400;">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($derniersProduits as $prod): ?>
                                <tr style="border-bottom:0.5px solid rgba(232,82,10,0.04);">
                                    <td style="padding:10px 4px; font-size:0.85rem; color:var(--cream);">
                                        <strong><?= e($prod['nom']) ?></strong>
                                    </td>
                                    <td style="padding:10px 4px; font-size:0.8rem; color:rgba(253,246,236,0.5);"><?= e($prod['prix']) ?></td>
                                    <td style="padding:10px 4px;">
                                        <?php if ($prod['actif']): ?>
                                            <span style="color:var(--green2); font-size:0.75rem;">● Actif</span>
                                        <?php else: ?>
                                            <span style="color:#EF4444; font-size:0.75rem;">● Inactif</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 768px) {
    .dashboard-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .admin-header .container {
        flex-direction: column;
        gap: 10px;
    }
    
    .admin-nav a {
        margin-left: 0;
        margin-right: 8px;
        font-size: 0.7rem;
    }
}
</style>

<?php require_once '../includes/footer.php'; ?>