<?php
// ============================================================
// fonctions.php — Fonctions utilitaires du portfolio
// Utilisé par toutes les pages PHP (public et admin)
// ============================================================

// Vérifie qu'un champ n'est pas vide après nettoyage des espaces
function champ_requis(string $valeur): bool {
    return !empty(trim($valeur));
}

// Échappe les caractères spéciaux HTML pour affichage sécurisé
function nettoyer(string $valeur): string {
    return htmlspecialchars(trim($valeur), ENT_QUOTES, 'UTF-8');
}

// Valide le format d'une adresse e-mail
function valider_email(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// ============================================================
// Protection CSRF — empêche les soumissions de formulaire
// depuis des sites tiers (Cross-Site Request Forgery)
// ============================================================

// Génère un jeton CSRF et le stocke en session (crée si absent)
function generer_jeton_csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Vérifie que le jeton soumis correspond au jeton de session
// hash_equals() protège contre les attaques par timing
function verifier_csrf(string $jeton_soumis): bool {
    return !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $jeton_soumis);
}

// Renouvelle le jeton CSRF après une connexion réussie
function renouveler_csrf(): void {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ============================================================
// Journalisation des visites
// ============================================================

// Enregistre la visite d'une page (IP + nom de page) dans la BDD
// Les erreurs sont journalisées sans bloquer l'affichage de la page
function enregistrer_visite(PDO $pdo, string $page): void {
    try {
        // Récupère l'IP réelle même derrière un proxy/load balancer
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'inconnue';
        // Prend uniquement la première IP en cas de liste (proxy chaîné)
        $ip = trim(explode(',', $ip)[0]);
        // Rejette toute valeur qui n'est pas une IP valide
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            $ip = 'inconnue';
        }

        $stmt = $pdo->prepare(
            'INSERT INTO visites (adresse_ip, page) VALUES (:ip, :page)'
        );
        $stmt->execute([':ip' => $ip, ':page' => $page]);
    } catch (PDOException $e) {
        // On log l'erreur sans l'afficher à l'utilisateur
        error_log('Erreur enregistrement visite : ' . $e->getMessage());
    }
}

// ============================================================
// Upload d'image pour les projets
// ============================================================

// Traite l'upload d'une image : vérifie le type MIME réel et l'extension,
// génère un nom de fichier unique et déplace le fichier vers $dossier.
// Retourne le nom du fichier créé, ou false en cas d'erreur.
function traiter_upload_image(array $fichier, string $dossier): string|false {
    $extensions_autorisees = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $mimes_autorises = [
        'image/jpeg', 'image/png', 'image/webp', 'image/gif',
    ];

    // Vérifie qu'il n'y a pas eu d'erreur lors de l'upload
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // Vérifie le type MIME réel du fichier (pas seulement l'extension)
    $info = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($info, $fichier['tmp_name']);
    finfo_close($info);

    if (!in_array($mime, $mimes_autorises, true)) {
        return false;
    }

    // Vérifie l'extension déclarée par l'utilisateur
    $ext = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $extensions_autorisees, true)) {
        return false;
    }

    // Génère un nom unique pour éviter les collisions
    $nom_fichier = uniqid('img_', true) . '.' . $ext;
    $chemin_complet = rtrim($dossier, '/') . '/' . $nom_fichier;

    // Déplace le fichier temporaire vers le dossier de destination
    if (!move_uploaded_file($fichier['tmp_name'], $chemin_complet)) {
        return false;
    }

    return $nom_fichier;
}
