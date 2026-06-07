<?php $page_courante = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar">
    <div class="logo">Chris<span>Euloge</span></div>
    <div class="nav-links">
        <a href="index.php"
            <?php if ($page_courante === 'index.php') echo 'class="actif"'; ?>>
            Accueil
        </a>
        <a href="a-propos.php"
            <?php if ($page_courante === 'a-propos.php') echo 'class="actif"'; ?>>
            A propos
        </a>
        <a href="competences.php"
            <?php if ($page_courante === 'competences.php') echo 'class="actif"'; ?>>
            Compétences
        </a>
        <a href="projets.php"
            <?php if ($page_courante === 'projets.php') echo 'class="actif"'; ?>>
            Projets
        </a>
        <a href="contact.php"
            <?php if ($page_courante === 'contact.php') echo 'class="actif"'; ?>>
            Contact
        </a>
    </div>
</nav>
