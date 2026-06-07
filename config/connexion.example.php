<?php
// Copier ce fichier en connexion.php et remplir les vraies valeurs
define('DB_HOST',    'localhost');        // Hôte fourni par l'hébergeur
define('DB_NAME',    'nom_de_la_base');  // Nom de la base MySQL
define('DB_USER',    'utilisateur');     // Nom d'utilisateur MySQL
define('DB_PASS',    'mot_de_passe');    // Mot de passe MySQL
define('DB_CHARSET', 'utf8mb4');

define('SITE_URL',  (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
                    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
define('ADMIN_URL', SITE_URL . '/admin');

try {
    $dsn = 'mysql:host=' . DB_HOST
         . ';dbname=' . DB_NAME
         . ';charset=' . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    error_log('Erreur PDO : ' . $e->getMessage());
    http_response_code(503);
    die('Une erreur est survenue. Veuillez réessayer plus tard.');
}
