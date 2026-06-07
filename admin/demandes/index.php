<?php
// ============================================================
// demandes/index.php — Liste de toutes les demandes de projet
// Affiche les demandes reçues via le formulaire public,
// avec indication visuelle des demandes non lues
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

// Récupère toutes les demandes, de la plus récente à la plus ancienne
$demandes = $pdo->query(
    'SELECT id, nom, email, type_projet, budget, lu, date_demande
     FROM demandes_projet ORDER BY date_demande DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes de projet — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Demandes de projet</h1>
        <p>Toutes les demandes reçues via le formulaire du portfolio.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Demandes (<?= count($demandes) ?>)</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type de projet</th>
                        <th>Budget</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($demandes)): ?>
                        <tr><td colspan="6" style="text-align:center;color:var(--text-muted)">Aucune demande reçue.</td></tr>
                    <?php else: ?>
                        <?php foreach ($demandes as $d): ?>
                            <!-- Ligne en surbrillance si la demande n'a pas encore été lue -->
                            <tr class="<?= $d['lu'] ? '' : 'non-lu' ?>">
                                <td><?= htmlspecialchars($d['nom']) ?></td>
                                <td><?= htmlspecialchars($d['type_projet']) ?></td>
                                <!-- Affiche un tiret si aucun budget n'a été précisé -->
                                <td><?= htmlspecialchars($d['budget'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($d['date_demande']) ?></td>
                                <td>
                                    <?php if ($d['lu']): ?>
                                        <span class="badge badge-neutral">Lu</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Non lu</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <!-- Lien vers le détail (marque aussi comme lu) -->
                                    <a href="voir.php?id=<?= $d['id'] ?>" class="btn btn-secondary btn-sm">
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
