<?php
$pageCourante = basename(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '');
$liensSalles = [
    'salle-internet'      => 'Internet',
    'salle-espace'        => 'Espace',
    'salle-sante-energie' => 'Santé & Énergie',
    'salle-neuralink'     => 'Neuralink',
];
?>
<header class="banniere">
    <link rel="icon" type="image/png" href="../image/logo.png">
    <div class="banniere-inner">
        <a href="accueil" class="lien-logo">
            <div class="logo">
                <img src="img/logo.png" alt="Logo du musée">

                <div class="titre">
                    <h1>Musée des Réussites</h1>
                    <p>2006 — 2046 | 40 ans d'innovations et de succès</p>
                </div>
            </div>
        </a>

        <nav class="nav-salles" aria-label="Salles du musée">
            <?php foreach ($liensSalles as $lien => $nom): ?>
                <a href="<?= $lien ?>"
                   class="nav-plaque<?= $pageCourante === $lien ? ' active' : '' ?>"
                   <?= $pageCourante === $lien ? 'aria-current="page"' : '' ?>><?= $nom ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
