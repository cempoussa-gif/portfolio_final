<?php
// ============================================================
// utilisateurs/index.php — Liste des comptes administrateurs
// Permet de créer, modifier ou supprimer un administrateur
// Un admin ne peut pas supprimer son propre compte
// ============================================================

session_start();
require __DIR__ . '/../../config/connexion.php';
require __DIR__ . '/../../fonctions.php';
require __DIR__ . '/../auth.php'; // Vérifie que l'admin est connecté

// Récupère le message flash (succès après création/modification/suppression)
$message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']); // Consomme le message pour ne l'afficher qu'une fois

// Récupère tous les administrateurs, du plus récent au plus ancien
$admins = $pdo->query(
    'SELECT id, prenom, nom, email, date_creation FROM administrateurs ORDER BY date_creation DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrateurs — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/../composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Administrateurs</h1>
        <p>Gérer les comptes ayant accès à l'espace d'administration.</p>
    </div>

    <!-- Message de confirmation après une action (création, modification, suppression) -->
    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2>Liste des administrateurs (<?= count($admins) ?>)</h2>
            <a href="creer.php" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Nouveau compte
            </a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Prénom</th>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Créé le</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['prenom']) ?></td>
                            <td><?= htmlspecialchars($a['nom']) ?></td>
                            <td><?= htmlspecialchars($a['email']) ?></td>
                            <td><?= htmlspecialchars($a['date_creation']) ?></td>
                            <td>
                                <div class="actions">
                                    <!-- Lien vers le formulaire de modification -->
                                    <a href="modifier.php?id=<?= $a['id'] ?>" class="btn btn-secondary btn-sm">
                                        <i class="fa-solid fa-pen"></i> Modifier
                                    </a>
                                    <?php if ($a['id'] !== (int) $_SESSION['admin_id']): ?>
                                        <!-- Lien vers la page de confirmation de suppression -->
                                        <a href="supprimer.php?id=<?= $a['id'] ?>" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i> Supprimer
                                        </a>
                                    <?php else: ?>
                                        <!-- Badge indiquant que c'est le compte connecté (non supprimable) -->
                                        <span class="badge badge-neutral" title="Vous ne pouvez pas supprimer votre propre compte">Vous</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
</body>
</html>
