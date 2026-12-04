
<?php
header('Content-Type: text/plain; charset=UTF-8');

echo "====================================\n";
echo "          SALLE ESPACE\n";
echo "====================================\n\n";

echo "Bienvenue dans la Salle Espace !\n";
echo "Découvrez les grandes réussites de l'exploration spatiale.\n\n";

if (!empty($reussitesSalleEspace)) {
    foreach ($reussitesSalleEspace as $reussite) {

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
echo "Fin de la visite de la Salle Espace\n";
echo "====================================\n";
