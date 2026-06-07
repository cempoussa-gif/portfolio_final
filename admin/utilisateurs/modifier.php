<?php
// ============================================================
// utilisateurs/modifier.php — Formulaire de modification d'un admin
// Permet de modifier le prénom, nom, email et mot de passe
// (le mot de passe est optionnel — laisser vide pour ne pas changer)
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

// Récupère et valide l'ID passé en paramètre GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Charge l'administrateur depuis la BDD
$stmt = $pdo->prepare('SELECT id, prenom, nom, email FROM administrateurs WHERE id = :id');
$stmt->execute([':id' => $id]);
$admin = $stmt->fetch();

if (!$admin) {
    // Admin introuvable → retour à la liste
    header('Location: index.php');
    exit;
}

$erreurs = [];
// Pré-remplit les champs avec les valeurs actuelles
$champs  = [
    'prenom' => $admin['prenom'],
    'nom'    => $admin['nom'],
    'email'  => $admin['email'],
];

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
        $nouveau_mdp = $_POST['mot_de_passe']  ?? '';
        $confirm     = $_POST['confirmer_mdp'] ?? '';

        // Validation des champs obligatoires
        if (!champ_requis($champs['prenom'])) $erreurs[] = 'Le prénom est obligatoire.';
        if (!champ_requis($champs['nom']))    $erreurs[] = 'Le nom est obligatoire.';
        if (!valider_email($champs['email'])) $erreurs[] = "L'adresse e-mail est invalide.";

        // Validation du mot de passe uniquement s'il est renseigné
        if ($nouveau_mdp !== '') {
            if (strlen($nouveau_mdp) < 8)    $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
            if ($nouveau_mdp !== $confirm)   $erreurs[] = 'Les mots de passe ne correspondent pas.';
        }

        // Vérifie l'unicité de l'email en excluant le compte courant
        if (empty($erreurs)) {
            $check = $pdo->prepare('SELECT id FROM administrateurs WHERE email = :email AND id != :id');
            $check->execute([':email' => $champs['email'], ':id' => $id]);
            if ($check->fetch()) {
                $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
            }
        }

        // Mise à jour en BDD uniquement si aucune erreur
        if (empty($erreurs)) {
            if ($nouveau_mdp !== '') {
                // Mise à jour avec nouveau mot de passe hashé
                $hash = password_hash($nouveau_mdp, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare(
                    'UPDATE administrateurs
                     SET prenom = :prenom, nom = :nom, email = :email, mot_de_passe = :mdp
                     WHERE id = :id'
                );
                $stmt->execute([
                    ':prenom' => $champs['prenom'],
                    ':nom'    => $champs['nom'],
                    ':email'  => $champs['email'],
                    ':mdp'    => $hash,
                    ':id'     => $id,
                ]);
            } else {
                // Mise à jour sans toucher au mot de passe
                $stmt = $pdo->prepare(
                    'UPDATE administrateurs
                     SET prenom = :prenom, nom = :nom, email = :email
                     WHERE id = :id'
                );
                $stmt->execute([
                    ':prenom' => $champs['prenom'],
                    ':nom'    => $champs['nom'],
                    ':email'  => $champs['email'],
                    ':id'     => $id,
                ]);
            }

            // Met à jour le prénom en session si c'est le compte de l'admin connecté
            if ($id === (int) $_SESSION['admin_id']) {
                $_SESSION['admin_prenom'] = $champs['prenom'];
            }

            // Message flash affiché après redirection
            $_SESSION['flash'] = 'Administrateur modifié avec succès.';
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
    <title>Modifier un administrateur — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Modifier un administrateur</h1>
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
            <form method="POST" action="modifier.php?id=<?= $id ?>">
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
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="mot_de_passe" class="form-control"
                               placeholder="Laisser vide pour ne pas changer">
                    </div>
                    <div class="form-group">
                        <label>Confirmer le mot de passe</label>
                        <input type="password" name="confirmer_mdp" class="form-control">
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Enregistrer
                    </button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
