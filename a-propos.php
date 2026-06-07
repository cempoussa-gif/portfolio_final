<?php
session_start();
require __DIR__ . '/config/connexion.php';
require __DIR__ . '/fonctions.php';
enregistrer_visite($pdo, 'a-propos');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chris Euloge | À Propos</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<?php require __DIR__ . '/composants/navigation.php'; ?>

    <section id="propos" class="section" style="padding-top: 10rem;">
        <h2 class="section-title">À Propos</h2>
        <div class="about-text">
            <p>Passionné par le code depuis plusieurs années, je conçois des solutions techniques élégantes pour
                répondre à des besoins métiers complexes. Mon approche combine rigueur technique et attention
                particulière pour offrir une expérience unique utilisateur.</p>
            <br>
            <p>Actuellement en formation développement web, je maîtrise les technologies frontend comme HTML, CSS et
                JavaScript, ainsi que les technologies backend comme PHP et MySQL. Je suis toujours à la recherche de
                nouveaux défis et de projets stimulants.</p>
            <br>
            <a href="contact.php" class="btn">Me contacter</a>
        </div>
    </section>

<?php require __DIR__ . '/composants/pied-de-page.php'; ?>

</body>

</html>
