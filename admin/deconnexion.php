<?php
// ============================================================
// deconnexion.php — Déconnexion de l'espace admin
// Détruit la session et redirige vers la page de connexion
// ============================================================

session_start();
require __DIR__ . '/../config/connexion.php';

// Supprime toutes les variables de session
session_unset();

// Détruit le fichier de session côté serveur
session_destroy();

// Redirige vers la page de connexion
header('Location: ' . ADMIN_URL . '/connexion.php');
exit;
