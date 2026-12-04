
<?php
header('Content-Type: text/plain; charset=UTF-8');

echo "====================================\n";
echo "       SALLE SANTÉ & ÉNERGIE\n";
echo "====================================\n\n";

echo "Bienvenue dans la Salle Santé & Énergie !\n";
echo "Découvrez les grandes avancées scientifiques dans les domaines\n";
echo "de la santé et de l'énergie.\n\n";

if (!empty($reussitesSalleSanteEnergie)) {
    foreach ($reussitesSalleSanteEnergie as $reussite) {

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
echo "Fin de la visite de la Salle Santé & Énergie\n";
echo "====================================\n";
