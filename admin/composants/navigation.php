<?php
$page_admin = basename($_SERVER['PHP_SELF']);
$dossier_admin = basename(dirname($_SERVER['PHP_SELF']));

function nav_actif(string ...$pages): string {
    global $page_admin, $dossier_admin;
    foreach ($pages as $p) {
        if ($page_admin === $p || $dossier_admin === $p) return 'actif';
    }
    return '';
}
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        Admin<br><span><?= htmlspecialchars($_SESSION['admin_prenom'] ?? '') ?></span>
    </div>

    <div class="sidebar-section-label">Navigation</div>

    <a href="<?= ADMIN_URL ?>/dashboard.php" class="<?= nav_actif('dashboard.php') ?>">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    <div class="sidebar-section-label">Contenu</div>

    <a href="<?= ADMIN_URL ?>/projets/index.php" class="<?= nav_actif('projets') ?>">
        <i class="fa-solid fa-folder-open"></i> Projets
    </a>

    <div class="sidebar-section-label">Réception</div>

    <a href="<?= ADMIN_URL ?>/messages/index.php" class="<?= nav_actif('messages') ?>">
        <i class="fa-solid fa-envelope"></i> Messages
    </a>

    <a href="<?= ADMIN_URL ?>/demandes/index.php" class="<?= nav_actif('demandes') ?>">
        <i class="fa-solid fa-file-lines"></i> Demandes
    </a>

    <div class="sidebar-section-label">Paramètres</div>

    <a href="<?= ADMIN_URL ?>/utilisateurs/index.php" class="<?= nav_actif('utilisateurs') ?>">
        <i class="fa-solid fa-users"></i> Administrateurs
    </a>

    <a href="<?= ADMIN_URL ?>/deconnexion.php">
        <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
    </a>

    <div class="sidebar-footer">Portfolio &copy; <?= date('Y') ?></div>
</aside>
