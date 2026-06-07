<?php
session_start();
require __DIR__ . '/config/connexion.php';
require __DIR__ . '/fonctions.php';
enregistrer_visite($pdo, 'projets');

// --- Recherche depuis la base de données ---
$mot_cle   = trim($_GET['q'] ?? '');
$resultats = [];

if ($mot_cle !== '') {
    $stmt = $pdo->prepare(
        'SELECT * FROM projets
         WHERE titre LIKE :q OR description LIKE :q
         ORDER BY date_creation DESC'
    );
    $stmt->execute([':q' => '%' . $mot_cle . '%']);
    $resultats = $stmt->fetchAll();
} else {
    $resultats = $pdo->query(
        'SELECT * FROM projets ORDER BY date_creation DESC'
    )->fetchAll();
}

// --- Formulaire de demande de projet ---
$erreurs_demande = [];
$succes_demande  = false;
$demande = [
    'nom'         => '',
    'email'       => '',
    'type_projet' => '',
    'description' => '',
    'budget'      => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreurs_demande['csrf'] = 'Requête invalide. Veuillez réessayer.';
    } else {
        $demande = [
            'nom'         => trim($_POST['nom']         ?? ''),
            'email'       => trim($_POST['email']       ?? ''),
            'type_projet' => trim($_POST['type_projet'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'budget'      => trim($_POST['budget']      ?? ''),
        ];

        if (!champ_requis($demande['nom']))
            $erreurs_demande['nom'] = 'Le nom est obligatoire.';

        if (!valider_email($demande['email']))
            $erreurs_demande['email'] = "L'adresse e-mail est invalide.";

        if (!champ_requis($demande['type_projet']))
            $erreurs_demande['type_projet'] = 'Veuillez choisir un type de projet.';

        if (!champ_requis($demande['description']))
            $erreurs_demande['description'] = 'La description du projet est obligatoire.';

        if (empty($erreurs_demande)) {
            $stmt = $pdo->prepare(
                'INSERT INTO demandes_projet (nom, email, type_projet, description, budget)
                 VALUES (:nom, :email, :type_projet, :description, :budget)'
            );
            $stmt->execute([
                ':nom'         => $demande['nom'],
                ':email'       => $demande['email'],
                ':type_projet' => $demande['type_projet'],
                ':description' => $demande['description'],
                ':budget'      => $demande['budget'] ?: null,
            ]);
            renouveler_csrf();
            $succes_demande = true;
        }
    }
}

$csrf = generer_jeton_csrf();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chris Euloge | Projets</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<?php require __DIR__ . '/composants/navigation.php'; ?>

    <section id="projets" class="section bg-alt" style="padding-top: 10rem;">
        <h2 class="title">Mes Projets</h2>

        <!-- Formulaire de recherche -->
        <form class="recherche-form" method="GET" action="projets.php">
            <input
                type="text"
                name="q"
                placeholder="Rechercher un projet..."
                value="<?= htmlspecialchars($mot_cle) ?>"
            >
            <button type="submit" class="btn">Rechercher</button>
        </form>

        <?php if ($mot_cle !== '') : ?>
            <p style="text-align:center; margin-bottom:2rem; color:var(--gray);">
                Résultats pour : <strong><?= htmlspecialchars($mot_cle) ?></strong>
                — <a href="projets.php">Réinitialiser</a>
            </p>
        <?php endif; ?>

        <!-- Affichage dynamique des projets depuis la base de données -->
        <div class="grid">
            <?php foreach ($resultats as $projet) : ?>
                <div class="carte-projet">
                    <?php if ($projet['image']) : ?>
                        <img
                            src="./images/projets/<?= htmlspecialchars($projet['image']) ?>"
                            alt="<?= htmlspecialchars($projet['titre']) ?>"
                            style="width:100%;border-radius:8px;margin-bottom:1rem;"
                        >
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($projet['titre']) ?></h3>
                    <p><?= htmlspecialchars($projet['description']) ?></p>
                    <div class="technologies">
                        <?php foreach (explode(',', $projet['technologies']) as $tech) : ?>
                            <span class="badge"><?= htmlspecialchars(trim($tech)) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($projet['lien']) : ?>
                        <a href="<?= htmlspecialchars($projet['lien']) ?>" target="_blank" class="btn" style="margin-top:1rem;">
                            Voir le projet
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($resultats)) : ?>
            <p style="text-align:center; color:var(--gray);">Aucun projet ne correspond à votre recherche.</p>
        <?php endif; ?>
    </section>

    <!-- Formulaire de demande de projet -->
    <section id="demande" class="section">
        <h2 class="title">Soumettre une demande de projet</h2>

        <?php if ($succes_demande) : ?>
            <div class="alerte-succes">
                <strong>Demande reçue !</strong>
                Merci <?= htmlspecialchars($demande['nom']) ?>, votre demande a bien été enregistrée.
                Je vous contacterai à l'adresse <?= htmlspecialchars($demande['email']) ?> dans les plus brefs délais.
            </div>
        <?php else : ?>

            <?php if (isset($erreurs_demande['csrf'])) : ?>
                <div class="alerte-erreur"><?= htmlspecialchars($erreurs_demande['csrf']) ?></div>
            <?php elseif (!empty($erreurs_demande)) : ?>
                <div class="alerte-erreur">Veuillez corriger les erreurs ci-dessous.</div>
            <?php endif; ?>

            <form class="contact-form" method="POST" action="projets.php#demande">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                <input
                    type="text"
                    name="nom"
                    placeholder="Votre nom *"
                    value="<?= htmlspecialchars($demande['nom']) ?>"
                >
                <?php if (isset($erreurs_demande['nom'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs_demande['nom']) ?></span>
                <?php endif; ?>

                <input
                    type="email"
                    name="email"
                    placeholder="Votre email *"
                    value="<?= htmlspecialchars($demande['email']) ?>"
                >
                <?php if (isset($erreurs_demande['email'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs_demande['email']) ?></span>
                <?php endif; ?>

                <select name="type_projet">
                    <option value="">-- Type de projet *--</option>
                    <option value="Site vitrine"
                        <?= $demande['type_projet'] === 'Site vitrine' ? 'selected' : '' ?>>
                        Site vitrine
                    </option>
                    <option value="E-commerce"
                        <?= $demande['type_projet'] === 'E-commerce' ? 'selected' : '' ?>>
                        E-commerce
                    </option>
                    <option value="Application web"
                        <?= $demande['type_projet'] === 'Application web' ? 'selected' : '' ?>>
                        Application web
                    </option>
                    <option value="Autre"
                        <?= $demande['type_projet'] === 'Autre' ? 'selected' : '' ?>>
                        Autre
                    </option>
                </select>
                <?php if (isset($erreurs_demande['type_projet'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs_demande['type_projet']) ?></span>
                <?php endif; ?>

                <textarea
                    name="description"
                    placeholder="Décrivez votre projet *"
                    rows="4"
                ><?= htmlspecialchars($demande['description']) ?></textarea>
                <?php if (isset($erreurs_demande['description'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs_demande['description']) ?></span>
                <?php endif; ?>

                <input
                    type="text"
                    name="budget"
                    placeholder="Budget estimé (ex : 500€ - 1000€)"
                    value="<?= htmlspecialchars($demande['budget']) ?>"
                >

                <button type="submit" class="btn">Envoyer la demande</button>
            </form>
        <?php endif; ?>
    </section>

<?php require __DIR__ . '/composants/pied-de-page.php'; ?>

</body>

</html>
