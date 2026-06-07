<?php
// ============================================================
// projets/index.php — Liste de tous les projets du portfolio
// Permet de créer, modifier ou supprimer un projet
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

// Récupère le message flash (succès après création/modification/suppression)
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']); // Consomme le message pour ne l'afficher qu'une fois

// Récupère tous les projets, du plus récent au plus ancien
$projets = $pdo->query(
    'SELECT id, titre, technologies, date_creation FROM projets ORDER BY date_creation DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projets — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Projets</h1>
        <p>Gérer les projets affichés sur le portfolio public.</p>
    </div>

    <!-- Message de confirmation après une action (création, modification, suppression) -->
    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2>Liste des projets (<?= count($projets) ?>)</h2>
            <a href="<?= ADMIN_URL ?>/projets/creer.php" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Nouveau projet
            </a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Technologies</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($projets)): ?>
                        <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">
                            Aucun projet. <a href="<?= ADMIN_URL ?>/projets/creer.php">Créer le premier</a>.
                        </td></tr>
                    <?php else: ?>
                        <?php foreach ($projets as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['titre']) ?></td>
                                <td><?= htmlspecialchars($p['technologies']) ?></td>
                                <td><?= htmlspecialchars($p['date_creation']) ?></td>
                                <td>
                                    <div class="actions">
                                        <!-- Lien vers le formulaire de modification -->
                                        <a href="modifier.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">
                                            <i class="fa-solid fa-pen"></i> Modifier
                                        </a>
                                        <!-- Lien vers la page de confirmation de suppression -->
                                        <a href="supprimer.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i> Supprimer
                                        </a>
                                    </div>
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
