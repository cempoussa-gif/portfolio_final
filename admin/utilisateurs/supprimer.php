<?php
// ============================================================
// utilisateurs/supprimer.php — Confirmation et suppression d'un admin
// Un admin ne peut pas supprimer son propre compte.
// La suppression nécessite une confirmation via formulaire POST.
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

// Empêche un admin de supprimer son propre compte
if ($id === (int) $_SESSION['admin_id']) {
    $_SESSION['flash'] = 'Vous ne pouvez pas supprimer votre propre compte.';
    header('Location: index.php');
    exit;
}

// Charge l'admin pour afficher son nom dans la confirmation
$stmt = $pdo->prepare('SELECT id, prenom, nom FROM administrateurs WHERE id = :id');
$stmt->execute([':id' => $id]);
$admin = $stmt->fetch();

if (!$admin) {
    // Admin introuvable → retour à la liste
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie le jeton CSRF avant de procéder à la suppression
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $_SESSION['flash'] = 'Requête invalide.';
        header('Location: index.php');
        exit;
    }

    // Supprime le compte administrateur de la base de données
    $stmt = $pdo->prepare('DELETE FROM administrateurs WHERE id = :id');
    $stmt->execute([':id' => $id]);

    // Message flash affiché après redirection
    $_SESSION['flash'] = 'Administrateur supprimé.';
    header('Location: index.php');
    exit;
}

// Génère le jeton CSRF à injecter dans le formulaire de confirmation
$csrf = generer_jeton_csrf();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un administrateur — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Supprimer un administrateur</h1>
        <p><a href="index.php">← Retour à la liste</a></p>
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Avertissement avant suppression définitive -->
            <div class="confirm-box">
                <strong>Attention</strong> — Cette action est irréversible.<br>
                Vous allez supprimer le compte de
                <strong><?= htmlspecialchars($admin['prenom'] . ' ' . $admin['nom']) ?></strong>.
            </div>

            <!-- Formulaire de confirmation (POST pour éviter la suppression par simple lien) -->
            <form method="POST" action="supprimer.php?id=<?= $id ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">
                <div class="actions">
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-trash"></i> Confirmer la suppression
                    </button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
