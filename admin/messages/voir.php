<?php
// ============================================================
// messages/voir.php — Détail d'un message de contact
// Affiche le contenu complet d'un message et le marque comme lu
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

// Cherche le message en base de données
$stmt = $pdo->prepare('SELECT * FROM messages_contact WHERE id = :id');
$stmt->execute([':id' => $id]);
$msg = $stmt->fetch();

if (!$msg) {
    // Message introuvable → retour à la liste
    header('Location: index.php');
    exit;
}

// Marque le message comme lu s'il ne l'est pas encore
if (!$msg['lu']) {
    $pdo->prepare('UPDATE messages_contact SET lu = 1 WHERE id = :id')
        ->execute([':id' => $id]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Message de <?= htmlspecialchars($msg['nom']) ?></h1>
        <p><a href="index.php">← Retour aux messages</a></p>
    </div>

    <!-- Détail complet du message -->
    <div class="card">
        <div class="card-body">
            <dl class="message-detail">
                <dt>Nom</dt>
                <dd><?= htmlspecialchars($msg['nom']) ?></dd>

                <dt>Email</dt>
                <dd>
                    <!-- Lien mailto pour répondre directement depuis le client mail -->
                    <a href="mailto:<?= htmlspecialchars($msg['email']) ?>">
                        <?= htmlspecialchars($msg['email']) ?>
                    </a>
                </dd>

                <dt>Date d'envoi</dt>
                <dd><?= htmlspecialchars($msg['date_envoi']) ?></dd>

                <dt>Message</dt>
                <dd><?= htmlspecialchars($msg['message']) ?></dd>
            </dl>

            <div style="margin-top:1.5rem;">
                <a href="index.php" class="btn btn-secondary">← Retour</a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
