
<?php
header('Content-Type: text/plain; charset=UTF-8');

// ==========================================
// COULEURS DU TERMINAL
// ==========================================
$cyan   = "\033[96m";
$bleu   = "\033[94m";
$vert   = "\033[92m";
$jaune  = "\033[93m";
$violet = "\033[95m";
$blanc  = "\033[97m";
$gris   = "\033[90m";
$gras   = "\033[1m";
$reset  = "\033[0m";

// ==========================================
// EN-TÊTE : SALLE ESPACE
// ==========================================
echo "\n";

echo $cyan . $gras;
echo "  ███████╗██████╗  █████╗  ██████╗███████╗\n";
echo "  ██╔════╝██╔══██╗██╔══██╗██╔════╝██╔════╝\n";
echo "  ███████╗██████╔╝███████║██║     █████╗  \n";
echo "  ╚════██║██╔═══╝ ██╔══██║██║     ██╔══╝  \n";
echo "  ███████║██║     ██║  ██║╚██████╗███████╗\n";
echo "  ╚══════╝╚═╝     ╚═╝  ╚═╝ ╚═════╝╚══════╝\n";
echo $reset;

echo $violet . $gras;
echo "                 SALLE ESPACE\n";
echo $reset;

echo $gris . "  ------------------------------------------\n";
echo $reset;

// ==========================================
// MESSAGE DE BIENVENUE
// ==========================================
echo $vert . $gras;
echo "       >>> BIENVENUE DANS LA SALLE ESPACE <<<\n\n";
echo $reset;

echo $blanc;
echo "  Partez a la decouverte des grandes reussites\n";
echo "  de l'exploration spatiale !\n";
echo "  Des premiers pas dans l'espace aux missions\n";
echo "  qui repoussent les limites de l'humanite.\n";
echo $reset;

echo "\n" . $cyan . $gras;
echo "  +----------------------------------------+\n";
echo "  |          ARCHIVES SPATIALES             |\n";
echo "  +----------------------------------------+\n";
echo $reset . "\n";

// ==========================================
// LISTE DES RÉUSSITES
// ==========================================
if (!empty($reussitesSalleEspace)) {

    $numero = 1;

    foreach ($reussitesSalleEspace as $reussite) {

        echo $violet . $gras;
        echo "  [ MISSION " . str_pad($numero, 2, "0", STR_PAD_LEFT) . " ] ";
        echo strtoupper($reussite->getTitre()) . "\n";
        echo $reset;

        echo $gris . "  ------------------------------------------\n";
        echo $reset;

        echo $jaune . $gras . "  INVENTEUR / CREATEUR\n" . $reset;
        echo "  " . $reussite->getInventeur() . "\n\n";

        echo $cyan . $gras . "  DESCRIPTION DE LA MISSION\n" . $reset;
        echo "  " . $reussite->getLegende() . "\n\n";

        echo $gris . "  ..........................................\n\n";
        echo $reset;

        $numero++;
    }

} else {

    echo $jaune . "  AUCUNE DONNEE DISPONIBLE\n" . $reset;
    echo "  Aucune reussite n'est disponible dans cette salle.\n\n";
}

// ==========================================
// FIN DE LA VISITE
// ==========================================
echo $cyan . $gras;
echo "  +----------------------------------------+\n";
echo "  |           FIN DE L'EXPLORATION         |\n";
echo "  +----------------------------------------+\n";
echo $reset;

echo $vert . "\n  >> MERCI D'AVOIR VISITE LA SALLE ESPACE ! <<\n\n";
echo $reset;

echo $gris;
echo "  SECTION : EXPLORATION SPATIALE\n";
echo "  STATUT : VISITE TERMINEE\n";
echo "  MODE : TERMINAL / CURL\n\n";
echo $reset;
