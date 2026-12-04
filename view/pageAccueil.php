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
                <div class = "titreCarte">
                    Carte de visite Musée
                </div>
                

                <div class="titreCarte">
                    Carte interactive du Musée
                </div>

                <div class="containerMusee">
                    <img src="img/muse.jpeg" alt="Carte du Musée des Réussites">

                    <!-- Salle 1 : Smartphones -->
                    <a href="http://localhost/NuitDeLinfo/index.php?controller=salleInternet&action=showPage" class="zone salle1" title="Smartphones - Révolution Mobile"></a>

                    <!-- Salle 2 : Intelligence artificielle -->
                    <a href="2.php" class="zone salle2" title="Intelligence Artificielle"></a>

                    <!-- Salle 3 : Réacteur thermonucléaire -->
                    <a href="http://localhost/NuitDeLinfo/index.php?controller=salleSanteEnergie&action=showPage" class="zone salle3" title="Réacteur thermonucléaire"></a>

                    <!-- Salle 4 : Lanceur réutilisable -->
                    <a href="http://localhost/NuitDeLinfo/index.php?controller=salleEspace&action=showPage" class="zone salle4" title="Lanceur réutilisable"></a>

                    <!-- Salle 5 : Biotechnologie -->
                    <a href="5.php" class="zone salle5" title="Vaccin ARNm - Biotechnologie"></a>

                    <!-- Salle 6 : Mars -->
                    <a href="6.php" class="zone salle6" title="Premiers pas sur Mars"></a>

                    <!-- Salle 7 : Porte connectée -->
                    <a href="7.php" class="zone salle7" title="Porte connectée"></a>

                    <!-- Salle 8 : Exposition d'art -->
                    <a href="8.php" class="zone salle8" title="Exposition d'art"></a>
                </div>
            </div>
        </div>
        <?php require 'view/bases/footer.php'; ?>
    </body>
</html>
