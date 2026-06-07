<?php
// ============================================================
// messages/index.php — Liste de tous les messages de contact
// Affiche les messages reçus via le formulaire public,
// avec indication visuelle des messages non lus
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

// Récupère tous les messages, du plus récent au plus ancien
$messages = $pdo->query(
    'SELECT id, nom, email, lu, date_envoi FROM messages_contact ORDER BY date_envoi DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Messages de contact</h1>
        <p>Tous les messages reçus via le formulaire de contact.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Messages (<?= count($messages) ?>)</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($messages)): ?>
                        <tr><td colspan="5" style="text-align:center;color:var(--text-muted)">Aucun message reçu.</td></tr>
                    <?php else: ?>
                        <?php foreach ($messages as $m): ?>
                            <!-- Ligne en surbrillance si le message n'a pas encore été lu -->
                            <tr class="<?= $m['lu'] ? '' : 'non-lu' ?>">
                                <td><?= htmlspecialchars($m['nom']) ?></td>
                                <td><?= htmlspecialchars($m['email']) ?></td>
                                <td><?= htmlspecialchars($m['date_envoi']) ?></td>
                                <td>
                                    <?php if ($m['lu']): ?>
                                        <span class="badge badge-neutral">Lu</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Non lu</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Lien vers le détail du message (marque aussi comme lu) -->
                                    <a href="voir.php?id=<?= $m['id'] ?>" class="btn btn-secondary btn-sm">
                                        <i class="fa-solid fa-eye"></i> Lire
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
