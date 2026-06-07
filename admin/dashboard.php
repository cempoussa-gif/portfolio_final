<?php
// ============================================================
// dashboard.php — Tableau de bord de l'espace admin
// Affiche les statistiques globales, les dernières visites
// et les dernières demandes de projet reçues
// ============================================================

session_start();
require __DIR__ . '/../config/connexion.php';
require __DIR__ . '/../fonctions.php';
require __DIR__ . '/auth.php'; // Vérifie que l'admin est connecté

// --- Statistiques globales ---
$nb_projets  = $pdo->query('SELECT COUNT(*) FROM projets')->fetchColumn();
$nb_msgs_nl  = $pdo->query('SELECT COUNT(*) FROM messages_contact WHERE lu = 0')->fetchColumn();
$nb_dem_nl   = $pdo->query('SELECT COUNT(*) FROM demandes_projet WHERE lu = 0')->fetchColumn();

// --- 5 dernières visites enregistrées ---
$visites = $pdo->query(
    'SELECT adresse_ip, page, date_visite FROM visites ORDER BY date_visite DESC LIMIT 5'
)->fetchAll();

// --- 5 dernières demandes de projet ---
$dernieres_demandes = $pdo->query(
    'SELECT nom, type_projet, date_demande, lu FROM demandes_projet ORDER BY date_demande DESC LIMIT 5'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/admin/admin.css">
</head>
<body>
<?php require __DIR__ . '/composants/navigation.php'; // Barre de navigation latérale ?>

<main class="main">
    <div class="page-header">
        <h1>Dashboard</h1>
        <p>Bienvenue, <?= htmlspecialchars($_SESSION['admin_prenom']) ?> — vue d'ensemble du portfolio.</p>
    </div>

    <!-- Cartes de statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?= $nb_projets ?></div>
            <div class="stat-label">Projets publiés</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $nb_msgs_nl ?></div>
            <div class="stat-label">Messages non lus</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= $nb_dem_nl ?></div>
            <div class="stat-label">Demandes non lues</div>
        </div>
    </div>

    <!-- Tableau des 5 dernières visites -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-eye"></i> 5 dernières visites</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Adresse IP</th>
                        <th>Page visitée</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($visites)): ?>
                        <tr><td colspan="3" style="text-align:center;color:var(--text-muted)">Aucune visite enregistrée.</td></tr>
                    <?php else: ?>
                        <?php foreach ($visites as $v): ?>
                            <tr>
                                <td><?= htmlspecialchars($v['adresse_ip']) ?></td>
                                <td><?= htmlspecialchars($v['page']) ?></td>
                                <td><?= htmlspecialchars($v['date_visite']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tableau des 5 dernières demandes de projet -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-file-lines"></i> 5 dernières demandes</h2>
            <a href="<?= ADMIN_URL ?>/demandes/index.php" class="btn btn-secondary btn-sm">Voir tout</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type de projet</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dernieres_demandes)): ?>
                        <tr><td colspan="4" style="text-align:center;color:var(--text-muted)">Aucune demande reçue.</td></tr>
                    <?php else: ?>
                        <?php foreach ($dernieres_demandes as $d): ?>
                            <!-- Ligne en surbrillance si la demande n'a pas encore été lue -->
                            <tr class="<?= $d['lu'] ? '' : 'non-lu' ?>">
                                <td><?= htmlspecialchars($d['nom']) ?></td>
                                <td><?= htmlspecialchars($d['type_projet']) ?></td>
                                <td><?= htmlspecialchars($d['date_demande']) ?></td>
                                <td>
                                    <?php if ($d['lu']): ?>
                                        <span class="badge badge-neutral">Lu</span>
                                    <?php else: ?>
                                        <span class="badge badge-info">Non lu</span>
                                    <?php endif; ?>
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
