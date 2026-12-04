<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="view/css/footer.css">
    <link rel="stylesheet" href="view/css/banniere.css">
    <link rel="stylesheet" href="view/css/style.css">
    <link rel="stylesheet" href="view/css/PageAccueil.css">
    <title>Musée des Réussites</title>
</head>
<body>
    <?php require 'view/bases/banniere.php'; ?>
    <?php
    $dialoguePath = 'mascotte/dialogues/accueil.json';
    $positionMascotte = 'right';
    require 'view/bases/mascotte.php';
    ?>
    <div class="content">
        <div class="texte">
            <h2>Bienvenue au Musée des Réussites</h2>
            <div class="insideContent">
                <p>
                    À travers l'exposition « Les réussites de l'Humanité »,
                    découvrez ce que j'ai pu observer lors de mon voyage
                    futuriste. J'y ai redécouvert les inventions de l'Homme
                    et leur potentiel, parfois encore inexploité.

                    Pourtant, je les ai vues de mes propres yeux.
                    Aujourd'hui, c'est à travers cette expérience que
                    je souhaite vous présenter les prouesses du passé,
                    les innovations du présent ainsi que les perspectives
                    et les réussites futures de l'Humanité.
                </p>
            </div>
            <div class="titreCarte">
                Carte interactive du Musée
            </div>
            <div class="containerMusee">
                <img src="img/muse.jpeg" alt="Carte du Musée des Réussites">
                <!-- Salle 1 : Internet -->
                <a href="index.php?controller=salleInternet&action=showPage"
                   class="zone salle1"
                   title="Internet - Réseau mondial">
                </a>
                <!-- Salle 2 : Neuralink -->
                <a href="index.php?controller=salleNeuralink&action=showPage"
                   class="zone salle2"
                   title="Neuralink / Interface Cerveau-Machine">
                </a>
                <!-- Salle 3 : Santé / Énergie -->
                <a href="index.php?controller=salleSanteEnergie&action=showPage"
                   class="zone salle3"
                   title="Santé / Énergie - Innovation Durable">
                </a>
                <!-- Salle 4 : Espace -->
                <a href="index.php?controller=salleEspace&action=showPage"
                   class="zone salle4"
                   title="Espace - Exploration et Mars">
                </a>
            </div>
        </div>
    </div>
    <?php require 'view/bases/footer.php'; ?>
</body>
</html>