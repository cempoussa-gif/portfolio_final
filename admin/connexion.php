<?php
// ============================================================
// connexion.php — Page de connexion à l'espace admin
// Traite le formulaire POST, vérifie les identifiants en BDD
// et crée la session si la connexion réussit
// ============================================================

session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../fonctions.php';

// Si l'admin est déjà connecté, on le redirige directement
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . '/dashboard.php');
    exit;
}

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie le jeton CSRF avant tout traitement
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreur = 'Requête invalide. Veuillez réessayer.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $mdp   = $_POST['mot_de_passe'] ?? '';

        // Recherche l'admin par e-mail (LIMIT 1 par sécurité)
        $stmt = $pdo->prepare(
            'SELECT id, prenom, mot_de_passe FROM administrateurs WHERE email = :email LIMIT 1'
        );
        $stmt->execute([':email' => $email]);
        $admin = $stmt->fetch();

        // Vérifie le mot de passe avec password_verify (bcrypt)
        if ($admin && password_verify($mdp, $admin['mot_de_passe'])) {
            // Renouvelle l'ID de session pour prévenir le session fixation
            session_regenerate_id(true);
            $_SESSION['admin_id']     = $admin['id'];
            $_SESSION['admin_prenom'] = $admin['prenom'];
            // Renouvelle le jeton CSRF après connexion
            renouveler_csrf();
            header('Location: ' . ADMIN_URL . '/dashboard.php');
            exit;
        }

        // Message générique pour ne pas révéler si l'email existe
        $erreur = 'Email ou mot de passe incorrect.';
    }
}

// Génère le jeton CSRF à injecter dans le formulaire
$csrf = generer_jeton_csrf();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — Connexion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <!-- Icône décorative du formulaire -->
        <div class="login-logo"><i class="fa-solid fa-shield-halved"></i></div>
        <h1>Espace Admin</h1>
        <p class="sub">Connectez-vous pour accéder au tableau de bord.</p>

        <!-- Message d'erreur si identifiants incorrects ou CSRF invalide -->
        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="POST" action="connexion.php">
            <!-- Jeton CSRF caché pour protéger contre les attaques CSRF -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    placeholder="admin@exemple.com"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    class="form-control"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; padding:.75rem;">
                <i class="fa-solid fa-right-to-bracket"></i> Se connecter
            </button>
        </form>
    </div>
</div>
</body>
</html>
