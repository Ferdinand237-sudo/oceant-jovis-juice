<?php
require_once '../includes/fonctions.php';

// Détruire la session
$_SESSION = [];
session_destroy();

// Rediriger vers la page de connexion
header('Location: login.php');
exit();
?>