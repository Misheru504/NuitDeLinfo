
<?php
header('Content-Type: text/plain; charset=UTF-8');

echo "====================================\n";
echo "          SALLE NEURALINK\n";
echo "====================================\n\n";

echo "Bienvenue dans la Salle Neuralink !\n";
echo "Découvrez les avancées des interfaces cerveau-machine\n";
echo "et les nouvelles possibilités offertes par cette technologie.\n\n";

if (!empty($reussitesSalleNeuralink)) {
    foreach ($reussitesSalleNeuralink as $reussite) {

        echo "------------------------------------\n";
        echo strtoupper($reussite->getTitre()) . "\n";
        echo "------------------------------------\n";

        echo "Inventeur : " . $reussite->getInventeur() . "\n\n";

        echo "Description :\n";
        echo $reussite->getLegende() . "\n\n";
    }
} else {
    echo "Aucune réussite n'est disponible dans cette salle.\n\n";
}

echo "====================================\n";
echo "Fin de la visite de la Salle Neuralink\n";
echo "====================================\n";
