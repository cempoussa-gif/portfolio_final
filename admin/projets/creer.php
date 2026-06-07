<?php
// ============================================================
// projets/creer.php — Formulaire de création d'un projet
// Traite le POST, valide les champs, gère l'upload d'image
// et insère le projet en base de données
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

$erreurs = [];
// Valeurs par défaut des champs (réaffichées en cas d'erreur)
$champs  = ['titre' => '', 'description' => '', 'technologies' => '', 'lien' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie le jeton CSRF avant tout traitement
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreurs[] = 'Requête invalide. Veuillez réessayer.';
    } else {
        // Récupère et nettoie les champs du formulaire
        $champs = [
            'titre'        => trim($_POST['titre']        ?? ''),
            'description'  => trim($_POST['description']  ?? ''),
            'technologies' => trim($_POST['technologies'] ?? ''),
            'lien'         => trim($_POST['lien']         ?? ''),
        ];

        // Validation des champs obligatoires
        if (!champ_requis($champs['titre']))        $erreurs[] = 'Le titre est obligatoire.';
        if (!champ_requis($champs['description']))  $erreurs[] = 'La description est obligatoire.';
        if (!champ_requis($champs['technologies'])) $erreurs[] = 'Les technologies sont obligatoires.';

        // Traitement de l'image si un fichier a été envoyé
        $nom_image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nom_image = traiter_upload_image(
                $_FILES['image'],
                __DIR__ . '/../../images/projets'
            );
            if ($nom_image === false) {
                $erreurs[] = 'Image invalide. Formats acceptés : jpg, jpeg, png, webp, gif.';
            }
        }

        // Insertion en BDD uniquement si aucune erreur
        if (empty($erreurs)) {
            $stmt = $pdo->prepare(
                'INSERT INTO projets (titre, description, technologies, image, lien)
                 VALUES (:titre, :description, :technologies, :image, :lien)'
            );
            $stmt->execute([
                ':titre'        => $champs['titre'],
                ':description'  => $champs['description'],
                ':technologies' => $champs['technologies'],
                ':image'        => $nom_image,
                // Stocke NULL si le lien est vide
                ':lien'         => $champs['lien'] ?: null,
            ]);

            // Message flash affiché après redirection
            $_SESSION['flash'] = 'Projet créé avec succès.';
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
    <title>Créer un projet — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Créer un projet</h1>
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
            <!-- enctype requis pour l'upload de fichier image -->
            <form method="POST" action="creer.php" enctype="multipart/form-data">
                <!-- Jeton CSRF caché -->
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                <div class="form-group">
                    <label>Titre <span class="requis">*</span></label>
                    <input type="text" name="titre" class="form-control"
                           value="<?= htmlspecialchars($champs['titre']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Description <span class="requis">*</span></label>
                    <textarea name="description" class="form-control" required><?= htmlspecialchars($champs['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Technologies <span class="requis">*</span></label>
                    <input type="text" name="technologies" class="form-control"
                           value="<?= htmlspecialchars($champs['technologies']) ?>"
                           placeholder="ex : HTML, CSS, JavaScript, PHP" required>
                    <div class="form-hint">Séparées par des virgules.</div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Lien externe</label>
                        <input type="url" name="lien" class="form-control"
                               value="<?= htmlspecialchars($champs['lien']) ?>"
                               placeholder="https://...">
                    </div>

                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,.gif">
                        <div class="form-hint">jpg, jpeg, png, webp, gif uniquement.</div>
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
