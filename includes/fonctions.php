<?php
// includes/fonctions.php
session_start();

/**
 * Sécurise une chaîne pour l'affichage HTML
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Vérifie si l'utilisateur est connecté (admin)
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirige vers une URL
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Vérifie l'accès admin
 */
function requireAdmin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * Génère un slug à partir d'un texte
 */
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'n-a';
}

/**
 * Tronque un texte
 */
function tronquer($texte, $longueur = 150) {
    if (strlen($texte) > $longueur) {
        return substr($texte, 0, $longueur) . '...';
    }
    return $texte;
}

/**
 * Upload d'image sécurisé
 */
function uploadImage($file, $dossier = '../uploads/') {
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Erreur lors du téléchargement.'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        return ['success' => false, 'message' => 'Format non autorisé. Utilisez JPG, PNG ou WEBP.'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Image trop volumineuse (max 5MB).'];
    }
    
    $nom = uniqid() . '.' . $ext;
    $destination = $dossier . $nom;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $nom];
    }
    
    return ['success' => false, 'message' => 'Erreur serveur inconnue.'];
}

/**
 * Affiche un message flash
 */
function flashMessage() {
    if (isset($_SESSION['flash'])) {
        $type = $_SESSION['flash']['type'] ?? 'info';
        $message = $_SESSION['flash']['message'] ?? '';
        unset($_SESSION['flash']);
        return "<div class='alert alert-{$type}'>{$message}</div>";
    }
    return '';
}

/**
 * Définit un message flash
 */
function setFlash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}
?>