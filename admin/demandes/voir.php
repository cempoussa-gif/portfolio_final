<?php
// ============================================================
// demandes/voir.php — Détail d'une demande de projet
// Affiche toutes les informations d'une demande et la marque comme lue
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

// Récupère et valide l'ID passé en paramètre GET
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    // ID absent ou invalide → retour à la liste
    header('Location: index.php');
    exit;
}

// Cherche la demande en base de données
$stmt = $pdo->prepare('SELECT * FROM demandes_projet WHERE id = :id');
$stmt->execute([':id' => $id]);
$demande = $stmt->fetch();

if (!$demande) {
    // Demande introuvable → retour à la liste
    header('Location: index.php');
    exit;
}

// Marque la demande comme lue si elle ne l'est pas encore
if (!$demande['lu']) {
    $pdo->prepare('UPDATE demandes_projet SET lu = 1 WHERE id = :id')
        ->execute([':id' => $id]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Demande de <?= htmlspecialchars($demande['nom']) ?></h1>
        <p><a href="index.php">← Retour aux demandes</a></p>
    </div>

    <!-- Détail complet de la demande -->
    <div class="card">
        <div class="card-body">
            <dl class="message-detail">
                <dt>Nom</dt>
                <dd><?= htmlspecialchars($demande['nom']) ?></dd>

                <dt>Email</dt>
                <dd>
                    <!-- Lien mailto pour répondre directement depuis le client mail -->
                    <a href="mailto:<?= htmlspecialchars($demande['email']) ?>">
                        <?= htmlspecialchars($demande['email']) ?>
                    </a>
                </dd>

                <dt>Type de projet</dt>
                <dd><?= htmlspecialchars($demande['type_projet']) ?></dd>

                <dt>Budget</dt>
                <dd><?= htmlspecialchars($demande['budget'] ?? 'Non précisé') ?></dd>

                <dt>Description</dt>
                <dd><?= htmlspecialchars($demande['description']) ?></dd>

                <dt>Date de la demande</dt>
                <dd><?= htmlspecialchars($demande['date_demande']) ?></dd>
            </dl>

            <div style="margin-top:1.5rem;">
                <a href="index.php" class="btn btn-secondary">← Retour</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
