<?php
session_start();
require __DIR__ . '/config/connexion.php';
require __DIR__ . '/fonctions.php';
enregistrer_visite($pdo, 'contact');

$erreurs = [];
$succes  = false;
$nom     = '';
$email   = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifier_csrf($_POST['csrf_token'] ?? '')) {
        $erreurs['csrf'] = 'Requête invalide. Veuillez réessayer.';
    } else {
        $nom     = trim($_POST['nom']     ?? '');
        $email   = trim($_POST['email']   ?? '');
        $message = trim($_POST['message'] ?? '');

        if (!champ_requis($nom))     $erreurs['nom']     = 'Le nom est obligatoire.';
        if (!valider_email($email))  $erreurs['email']   = "L'adresse e-mail est invalide.";
        if (!champ_requis($message)) $erreurs['message'] = 'Le message ne peut pas être vide.';

        if (empty($erreurs)) {
            $stmt = $pdo->prepare(
                'INSERT INTO messages_contact (nom, email, message)
                 VALUES (:nom, :email, :message)'
            );
            $stmt->execute([
                ':nom'     => $nom,
                ':email'   => $email,
                ':message' => $message,
            ]);
            renouveler_csrf();
            $succes = true;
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
    <title>Chris Euloge | Contact</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<?php require __DIR__ . '/composants/navigation.php'; ?>

    <section id="contact" class="section" style="padding-top: 10rem;">
        <h2 class="title">Contact</h2>

        <?php if ($succes) : ?>
            <div class="alerte-succes">
                <strong>Message envoyé !</strong> Merci <?= htmlspecialchars($nom) ?>,
                je vous répondrai dès que possible à l'adresse <?= htmlspecialchars($email) ?>.
            </div>
        <?php else : ?>

            <?php if (isset($erreurs['csrf'])) : ?>
                <div class="alerte-erreur"><?= htmlspecialchars($erreurs['csrf']) ?></div>
            <?php elseif (!empty($erreurs)) : ?>
                <div class="alerte-erreur">
                    Veuillez corriger les erreurs ci-dessous avant d'envoyer le formulaire.
                </div>
            <?php endif; ?>

            <form class="contact-form" method="POST" action="contact.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                <input
                    type="text"
                    name="nom"
                    placeholder="Votre nom *"
                    value="<?= htmlspecialchars($nom) ?>"
                >
                <?php if (isset($erreurs['nom'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs['nom']) ?></span>
                <?php endif; ?>

                <input
                    type="email"
                    name="email"
                    placeholder="Votre email *"
                    value="<?= htmlspecialchars($email) ?>"
                >
                <?php if (isset($erreurs['email'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs['email']) ?></span>
                <?php endif; ?>

                <textarea
                    name="message"
                    placeholder="Votre message *"
                    rows="5"
                ><?= htmlspecialchars($message) ?></textarea>
                <?php if (isset($erreurs['message'])) : ?>
                    <span class="erreur-champ"><?= htmlspecialchars($erreurs['message']) ?></span>
                <?php endif; ?>

                <button type="submit" class="btn">Envoyer</button>
            </form>

        <?php endif; ?>
    </section>

<?php require __DIR__ . '/composants/pied-de-page.php'; ?>

</body>

</html>
