<?php
// ============================================================
// auth.php — Garde de session pour l'espace admin
// À inclure en tête de chaque page protégée de l'admin.
// Redirige vers la page de connexion si l'admin n'est pas connecté.
// ============================================================

// Démarre la session si elle n'est pas encore active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si admin_id absent en session → l'utilisateur n'est pas connecté
if (empty($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . '/connexion.php');
    exit;
}
