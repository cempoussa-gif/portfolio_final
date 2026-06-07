<?php
// ============================================================
// projets/modifier.php — Formulaire de modification d'un projet
// Charge les données existantes, traite le POST et met à jour
// le projet en BDD (avec remplacement optionnel de l'image)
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

// Charge le projet depuis la BDD
$stmt = $pdo->prepare('SELECT * FROM projets WHERE id = :id');
$stmt->execute([':id' => $id]);
$projet = $stmt->fetch();

if (!$projet) {
    // Projet introuvable → retour à la liste
    header('Location: index.php');
    exit;
}

$erreurs = [];
// Pré-remplit les champs avec les valeurs actuelles du projet
$champs  = [
    'titre'        => $projet['titre'],
    'description'  => $projet['description'],
    'technologies' => $projet['technologies'],
    'lien'         => $projet['lien'] ?? '',
];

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

        // Conserve l'image actuelle par défaut
        $nom_image = $projet['image'];

        // Traite le nouvel upload si un fichier a été envoyé
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nouvel_image = traiter_upload_image(
                $_FILES['image'],
                __DIR__ . '/../../images/projets'
            );
            if ($nouvel_image === false) {
                $erreurs[] = 'Image invalide. Formats acceptés : jpg, jpeg, png, webp, gif.';
            } else {
                // Supprime l'ancienne image du disque pour libérer l'espace
                if ($projet['image']) {
                    $chemin_ancien = __DIR__ . '/../../images/projets/' . $projet['image'];
                    if (is_file($chemin_ancien)) {
                        unlink($chemin_ancien);
                    }
                }
                $nom_image = $nouvel_image;
            }
        }

        // Mise à jour en BDD uniquement si aucune erreur
        if (empty($erreurs)) {
            $stmt = $pdo->prepare(
                'UPDATE projets
                 SET titre = :titre, description = :description,
                     technologies = :technologies, image = :image, lien = :lien
                 WHERE id = :id'
            );
            $stmt->execute([
                ':titre'        => $champs['titre'],
                ':description'  => $champs['description'],
                ':technologies' => $champs['technologies'],
                ':image'        => $nom_image,
                ':lien'         => $champs['lien'] ?: null,
                ':id'           => $id,
            ]);

            // Message flash affiché après redirection
            $_SESSION['flash'] = 'Projet modifié avec succès.';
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
    <title>Modifier un projet — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Modifier le projet</h1>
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
            <form method="POST" action="modifier.php?id=<?= $id ?>" enctype="multipart/form-data">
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
                        <?php if ($projet['image']): ?>
                            <!-- Aperçu de l'image actuelle -->
                            <div style="margin-bottom:.5rem;">
                                <img src="<?= SITE_URL ?>/images/projets/<?= htmlspecialchars($projet['image']) ?>"
                                     alt="Image actuelle" style="max-height:80px;border-radius:6px;">
                                <div class="form-hint">Image actuelle. Déposer un nouveau fichier pour la remplacer.</div>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp,.gif">
                        <div class="form-hint">Laisser vide pour conserver l'image actuelle.</div>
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
