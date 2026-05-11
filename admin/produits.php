<?php
$isAdmin = true;
require_once '../includes/db.php';
require_once '../includes/fonctions.php';
requireAdmin();

$action = $_GET['action'] ?? 'liste';
$id = $_GET['id'] ?? null;
$errors = [];

// TRAITEMENT AJOUT/MODIFICATION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $categorie = $_POST['categorie'] ?? 'jus';
    $description = trim($_POST['description'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $bienfaits = trim($_POST['bienfaits'] ?? '');
    $prix = trim($_POST['prix'] ?? '');
    $quantite = trim($_POST['quantite'] ?? '');
    $en_avant = isset($_POST['en_avant']) ? 1 : 0;
    $actif = isset($_POST['actif']) ? 1 : 0;
    
    if (empty($nom)) $errors[] = 'Le nom du produit est requis.';
    
    $imageName = $_POST['image_actuelle'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image'], '../uploads/');
        if ($uploadResult['success']) {
            $imageName = $uploadResult['filename'];
        } else {
            $errors[] = $uploadResult['message'];
        }
    }
    
    if (empty($errors)) {
        if ($action === 'modifier' && $id) {
            $stmt = $pdo->prepare("UPDATE produits SET nom=?, categorie=?, description=?, ingredients=?, bienfaits=?, image=?, prix=?, quantite=?, en_avant=?, actif=? WHERE id=?");
            $stmt->execute([$nom, $categorie, $description, $ingredients, $bienfaits, $imageName, $prix, $quantite, $en_avant, $actif, $id]);
            setFlash('Produit mis à jour avec succès !', 'success');
        } else {
            $stmt = $pdo->prepare("INSERT INTO produits (nom, categorie, description, ingredients, bienfaits, image, prix, quantite, en_avant, actif) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $categorie, $description, $ingredients, $bienfaits, $imageName, $prix, $quantite, $en_avant, $actif]);
            setFlash('Produit ajouté avec succès !', 'success');
        }
        redirect('produits.php');
    }
}

// SUPPRESSION
if ($action === 'supprimer' && $id) {
    $stmt = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    setFlash('Produit supprimé.', 'success');
    redirect('produits.php');
}

// RÉCUPÉRATION PRODUIT POUR MODIFICATION
$produit = null;
if ($action === 'modifier' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);
    $produit = $stmt->fetch();
    if (!$produit) {
        setFlash('Produit introuvable.', 'error');
        redirect('produits.php');
    }
}

// LISTE DES PRODUITS
$stmt = $pdo->query("SELECT * FROM produits ORDER BY created_at DESC");
$produits = $stmt->fetchAll();

$pageTitle = "Gestion des produits";
require_once '../includes/header.php';
?>

<div style="padding: 30px 0; min-height: 80vh;">
    <div class="container">
        <?php if ($action === 'ajouter' || $action === 'modifier'): ?>
            
            <!-- FORMULAIRE -->
            <div style="max-width: 700px; margin: 0 auto;">
                <div class="section-tag reveal">
                    <?= $action === 'ajouter' ? 'Nouveau produit' : 'Modifier le produit' ?>
                </div>
                <h1 style="font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:900; color:var(--cream); margin-bottom:28px;">
                    <?= $action === 'ajouter' ? 'Ajouter un produit' : 'Modifier' ?>
                </h1>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <ul style="margin:0; padding-left:16px;">
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" style="background:var(--dark2); padding:28px; border-radius:20px; border:0.5px solid rgba(232,82,10,0.12);">
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                        <div class="form-group">
                            <label for="nom">Nom du produit *</label>
                            <input type="text" id="nom" name="nom" class="form-control" 
                                   value="<?= e($produit['nom'] ?? $_POST['nom'] ?? '') ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="categorie">Catégorie</label>
                            <select id="categorie" name="categorie" class="form-control">
                                <option value="jus" <?= ($produit['categorie'] ?? '') === 'jus' ? 'selected' : '' ?>>Jus</option>
                                <option value="fruits_seches" <?= ($produit['categorie'] ?? '') === 'fruits_seches' ? 'selected' : '' ?>>Fruits séchés</option>
                                <option value="vin" <?= ($produit['categorie'] ?? '') === 'vin' ? 'selected' : '' ?>>Vin</option>
                                <option value="the" <?= ($produit['categorie'] ?? '') === 'the' ? 'selected' : '' ?>>Thé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="3"><?= e($produit['description'] ?? $_POST['description'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="ingredients">Ingrédients</label>
                        <input type="text" id="ingredients" name="ingredients" class="form-control" 
                               value="<?= e($produit['ingredients'] ?? $_POST['ingredients'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="bienfaits">Bienfaits</label>
                        <input type="text" id="bienfaits" name="bienfaits" class="form-control" 
                               value="<?= e($produit['bienfaits'] ?? $_POST['bienfaits'] ?? '') ?>">
                    </div>
                    
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">
                        <div class="form-group">
                            <label for="prix">Prix</label>
                            <input type="text" id="prix" name="prix" class="form-control" 
                                   value="<?= e($produit['prix'] ?? $_POST['prix'] ?? '') ?>" placeholder="Ex: 1500 FCFA">
                        </div>
                        
                        <div class="form-group">
                            <label for="quantite">Volume/Quantité</label>
                            <input type="text" id="quantite" name="quantite" class="form-control" 
                                   value="<?= e($produit['quantite'] ?? $_POST['quantite'] ?? '') ?>" placeholder="Ex: 50 cl">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Image</label>
                        <?php if ($produit && $produit['image']): ?>
                            <div style="margin-bottom:8px;">
                                <img src="../uploads/<?= e($produit['image']) ?>" style="max-width:120px; border-radius:8px;">
                                <input type="hidden" name="image_actuelle" value="<?= e($produit['image']) ?>">
                            </div>
                        <?php endif; ?>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <small style="color:rgba(253,246,236,0.3);">JPG, PNG ou WEBP. Max 5MB.</small>
                    </div>
                    
                    <div style="display:flex; gap:20px; margin-top:16px;">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:rgba(253,246,236,0.6); font-size:0.85rem;">
                            <input type="checkbox" name="en_avant" value="1" <?= ($produit['en_avant'] ?? false) ? 'checked' : '' ?>>
                            Mettre en avant
                        </label>
                        
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:rgba(253,246,236,0.6); font-size:0.85rem;">
                            <input type="checkbox" name="actif" value="1" 
                                   <?= ($produit['actif'] ?? true) ? 'checked' : '' ?>
                                   <?= !$produit && $action === 'ajouter' ? 'checked' : '' ?>>
                            Actif
                        </label>
                    </div>
                    
                    <div style="margin-top:24px; display:flex; gap:12px;">
                        <button type="submit" class="btn-main" style="cursor:pointer;">
                            <i class="fas fa-save"></i> <?= $action === 'ajouter' ? 'Ajouter' : 'Enregistrer' ?>
                        </button>
                        <a href="produits.php" class="btn-outline" style="text-decoration:none;">Annuler</a>
                    </div>
                </form>
            </div>
            
        <?php else: ?>
            <!-- LISTE -->
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px; flex-wrap:wrap; gap:12px;">
                <div>
                    <div class="section-tag">Gestion</div>
                    <h1 style="font-family:'Playfair Display',serif; font-size:1.8rem; font-weight:900; color:var(--cream); margin:0;">
                        Produits
                    </h1>
                </div>
                <a href="produits.php?action=ajouter" class="btn-main" style="text-decoration:none;">
                    <i class="fas fa-plus"></i> Ajouter un produit
                </a>
            </div>
            
            <?= flashMessage(); ?>
            
            <?php if (empty($produits)): ?>
                <div style="text-align:center; padding:60px; background:var(--dark2); border-radius:20px; border:0.5px solid rgba(232,82,10,0.1);">
                    <div style="font-size:3rem; opacity:0.2; margin-bottom:16px;">📦</div>
                    <h3 style="font-family:'Playfair Display',serif; color:var(--cream);">Aucun produit</h3>
                    <p style="color:rgba(253,246,236,0.3);">Ajoutez votre premier produit.</p>
                    <a href="produits.php?action=ajouter" class="btn-main" style="text-decoration:none; margin-top:12px; display:inline-block;">Ajouter</a>
                </div>
            <?php else: ?>
                <div style="background:var(--dark2); border-radius:16px; overflow:hidden; border:0.5px solid rgba(232,82,10,0.1);">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Catégorie</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($produits as $p): ?>
                                <tr>
                                    <td>
                                        <img src="../uploads/<?= e($p['image']) ?>" 
                                             style="width:44px; height:44px; object-fit:cover; border-radius:8px;"
                                             onerror="this.src='../assets/images/default-product.jpg'">
                                    </td>
                                    <td>
                                        <strong style="color:var(--cream);"><?= e($p['nom']) ?></strong>
                                        <?php if ($p['en_avant']): ?>
                                            <span style="background:rgba(245,166,35,0.2); color:var(--gold); padding:2px 8px; border-radius:10px; font-size:0.6rem; margin-left:6px;">★ Avant</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="color:rgba(253,246,236,0.5);"><?= e($p['categorie']) ?></td>
                                    <td style="color:var(--orange); font-weight:500;"><?= e($p['prix']) ?></td>
                                    <td>
                                        <?php if ($p['actif']): ?>
                                            <span style="color:var(--green2); font-size:0.8rem;">● Actif</span>
                                        <?php else: ?>
                                            <span style="color:#EF4444; font-size:0.8rem;">● Inactif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="produits.php?action=modifier&id=<?= $p['id'] ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <a href="produits.php?action=supprimer&id=<?= $p['id'] ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('Supprimer ce produit ?');">
                                            <i class="fas fa-trash"></i> Supprimer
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