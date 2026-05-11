<?php
$isAdmin = true;
$pageTitle = "Messages";
require_once '../includes/db.php';
require_once '../includes/fonctions.php';
requireAdmin();

// Marquer comme lu
if (isset($_GET['lu']) && $_GET['lu']) {
    $stmt = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
    $stmt->execute([$_GET['lu']]);
}

// Supprimer
if (isset($_GET['supprimer']) && $_GET['supprimer']) {
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$_GET['supprimer']]);
    setFlash('Message supprimé.', 'success');
    redirect('messages.php');
}

// Récupérer tous les messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC");
$messages = $stmt->fetchAll();

// Message unique
$messageDetail = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $messageDetail = $stmt->fetch();
    
    if ($messageDetail && !$messageDetail['lu']) {
        $stmt = $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $messageDetail['lu'] = 1;
    }
}

require_once '../includes/header.php';
?>

<div style="padding: 30px 0; min-height: 80vh;">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
            <div>
                <div class="section-tag">Communication</div>
                <h1 style="font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:900; color:var(--cream); margin:0;">
                    Messages
                    <?php
                    $nbNonLus = $pdo->query("SELECT COUNT(*) FROM messages WHERE lu = 0")->fetchColumn();
                    if ($nbNonLus > 0):
                    ?>
                        <span style="background:var(--orange); color:white; padding:3px 12px; border-radius:15px; font-size:0.7rem; font-family:'Outfit',sans-serif; vertical-align:middle; margin-left:8px;">
                            <?= $nbNonLus ?> non lu(s)
                        </span>
                    <?php endif; ?>
                </h1>
            </div>
        </div>
        
        <?= flashMessage(); ?>
        
        <?php if ($messageDetail): ?>
            <!-- DÉTAIL MESSAGE -->
            <div style="max-width:700px; margin:0 auto;">
                <a href="messages.php" style="color:var(--gold); text-decoration:none; margin-bottom:16px; display:inline-block; font-size:0.85rem;">
                    <i class="fas fa-arrow-left"></i> Retour aux messages
                </a>
                
                <div style="background:var(--dark2); padding:28px; border-radius:20px; border:0.5px solid rgba(232,82,10,0.12);">
                    <div style="display:flex; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
                        <div>
                            <h3 style="font-family:'Playfair Display',serif; font-size:1.2rem; color:var(--cream); margin:0 0 4px 0;">
                                <?= e($messageDetail['sujet'] ?: 'Sans sujet') ?>
                            </h3>
                            <p style="color:rgba(253,246,236,0.4); margin:0; font-size:0.85rem;">
                                De : <strong style="color:var(--cream);"><?= e($messageDetail['nom']) ?></strong>
                                (<?= e($messageDetail['email']) ?>)
                                <?php if ($messageDetail['telephone']): ?>
                                    | 📞 <?= e($messageDetail['telephone']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <small style="color:rgba(253,246,236,0.25);">
                            <?= date('d/m/Y à H:i', strtotime($messageDetail['date_envoi'])) ?>
                        </small>
                    </div>
                    
                    <div style="background:rgba(232,82,10,0.04); padding:20px; border-radius:12px; line-height:1.8; color:rgba(253,246,236,0.7); font-size:0.9rem;">
                        <?= nl2br(e($messageDetail['message'])) ?>
                    </div>
                    
                    <div style="margin-top:20px; display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="mailto:<?= e($messageDetail['email']) ?>" class="btn-main" style="text-decoration:none; font-size:0.8rem;">
                            <i class="fas fa-reply"></i> Répondre par email
                        </a>
                        <a href="messages.php?supprimer=<?= $messageDetail['id'] ?>" 
                           class="btn-delete" 
                           onclick="return confirm('Supprimer ce message ?');"
                           style="text-decoration:none;">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- LISTE MESSAGES -->
            <?php if (empty($messages)): ?>
                <div style="text-align:center; padding:60px; background:var(--dark2); border-radius:20px; border:0.5px solid rgba(232,82,10,0.1);">
                    <div style="font-size:3rem; opacity:0.2; margin-bottom:16px;">📭</div>
                    <h3 style="font-family:'Playfair Display',serif; color:var(--cream);">Aucun message</h3>
                    <p style="color:rgba(253,246,236,0.3);">Les messages de vos clients apparaîtront ici.</p>
                </div>
            <?php else: ?>
                <div style="background:var(--dark2); border-radius:16px; overflow:hidden; border:0.5px solid rgba(232,82,10,0.1);">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Statut</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Sujet</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr style="<?= !$msg['lu'] ? 'background:rgba(232,82,10,0.04);' : '' ?>">
                                    <td>
                                        <?php if (!$msg['lu']): ?>
                                            <span style="background:var(--orange); color:white; padding:3px 10px; border-radius:12px; font-size:0.65rem;">
                                                Nouveau
                                            </span>
                                        <?php else: ?>
                                            <span style="color:rgba(253,246,236,0.25); font-size:0.75rem;">Lu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="color:var(--cream); font-weight:<?= !$msg['lu'] ? '600' : '400' ?>;"><?= e($msg['nom']) ?></td>
                                    <td style="color:rgba(253,246,236,0.4);"><?= e($msg['email']) ?></td>
                                    <td style="color:rgba(253,246,236,0.5);"><?= e(tronquer($msg['sujet'] ?: 'Sans sujet', 30)) ?></td>
                                    <td style="color:rgba(253,246,236,0.3); font-size:0.8rem;"><?= date('d/m/Y H:i', strtotime($msg['date_envoi'])) ?></td>
                                    <td>
                                        <a href="messages.php?id=<?= $msg['id'] ?>" class="btn-edit">
                                            <i class="fas fa-eye"></i> Lire
                                        </a>
                                        <a href="messages.php?supprimer=<?= $msg['id'] ?>" 
                                           class="btn-delete"
                                           onclick="return confirm('Supprimer ce message ?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>