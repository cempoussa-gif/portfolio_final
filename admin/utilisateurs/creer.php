<?php
// ============================================================
// utilisateurs/creer.php — Formulaire de création d'un admin
// Valide les champs, vérifie l'unicité de l'email et insère
// le nouveau compte administrateur en base de données
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

$erreurs = [];
// Valeurs par défaut des champs (réaffichées en cas d'erreur)
$champs  = ['prenom' => '', 'nom' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie le jeton CSRF avant tout traitement
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreurs[] = 'Requête invalide. Veuillez réessayer.';
    } else {
        // Récupère et nettoie les champs du formulaire
        $champs = [
            'prenom' => trim($_POST['prenom'] ?? ''),
            'nom'    => trim($_POST['nom']    ?? ''),
            'email'  => trim($_POST['email']  ?? ''),
        ];
        $mdp     = $_POST['mot_de_passe']     ?? '';
        $confirm = $_POST['confirmer_mdp']    ?? '';

        // Validation des champs obligatoires
        if (!champ_requis($champs['prenom'])) $erreurs[] = 'Le prénom est obligatoire.';
        if (!champ_requis($champs['nom']))    $erreurs[] = 'Le nom est obligatoire.';
        if (!valider_email($champs['email'])) $erreurs[] = "L'adresse e-mail est invalide.";
        if (strlen($mdp) < 8)                $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        if ($mdp !== $confirm)               $erreurs[] = 'Les mots de passe ne correspondent pas.';

        // Vérifie que l'email n'est pas déjà utilisé par un autre compte
        if (empty($erreurs)) {
            $check = $pdo->prepare('SELECT id FROM administrateurs WHERE email = :email');
            $check->execute([':email' => $champs['email']]);
            if ($check->fetch()) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }

        // Insertion en BDD uniquement si aucune erreur
        if (empty($erreurs)) {
            // Hash du mot de passe avec bcrypt
            $hash = password_hash($mdp, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare(
                'INSERT INTO administrateurs (prenom, nom, email, mot_de_passe)
                 VALUES (:prenom, :nom, :email, :mdp)'
            );
            $stmt->execute([
                ':prenom' => $champs['prenom'],
                ':nom'    => $champs['nom'],
                ':email'  => $champs['email'],
                ':mdp'    => $hash,
            ]);

            // Message flash affiché après redirection
            $_SESSION['flash'] = 'Administrateur créé avec succès.';
            header('Location: index.php');
            exit;
        }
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
    <title>Créer un administrateur — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Créer un administrateur</h1>
        <p><a href="index.php">← Retour à la liste</a></p>
    </div>

    <!-- Affichage des erreurs de validation -->
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php foreach ($erreurs as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="creer.php">
                <!-- Jeton CSRF caché -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Prénom <span class="requis">*</span></label>
                        <input type="text" name="prenom" class="form-control"
                               value="<?= htmlspecialchars($champs['prenom']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nom <span class="requis">*</span></label>
                        <input type="text" name="nom" class="form-control"
                               value="<?= htmlspecialchars($champs['nom']) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Adresse e-mail <span class="requis">*</span></label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($champs['email']) ?>" required>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Mot de passe <span class="requis">*</span></label>
                        <input type="password" name="mot_de_passe" class="form-control"
                               placeholder="8 caractères minimum" required>
                    </div>
                    <div class="form-group">
                        <label>Confirmer le mot de passe <span class="requis">*</span></label>
                        <input type="password" name="confirmer_mdp" class="form-control" required>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-user-plus"></i> Créer le compte
                    </button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
