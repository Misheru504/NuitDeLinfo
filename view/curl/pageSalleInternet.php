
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
// EN-TÊTE : SALLE INTERNET
// ==========================================
echo "\n";

echo $bleu . $gras;
echo "  ██╗███╗   ██╗████████╗███████╗██████╗ \n";
echo "  ██║████╗  ██║╚══██╔══╝██╔════╝██╔══██╗\n";
echo "  ██║██╔██╗ ██║   ██║   █████╗  ██████╔╝\n";
echo "  ██║██║╚██╗██║   ██║   ██╔══╝  ██╔══██╗\n";
echo "  ██║██║ ╚████║   ██║   ███████╗██║  ██║\n";
echo "  ╚═╝╚═╝  ╚═══╝   ╚═╝   ╚══════╝╚═╝  ╚═╝\n";
echo $reset;

echo $cyan . $gras;
echo "               SALLE INTERNET\n";
echo $reset;

echo $gris . "  ==========================================\n";
echo $reset;

// ==========================================
// CONNEXION AU RESEAU
// ==========================================
echo $vert . $gras;
echo "  [OK] CONNEXION AU RESEAU ETABLIE\n";
echo "  [OK] BASE DE DONNEES CHARGEE\n";
echo "  [OK] ACCES A L'EXPOSITION AUTORISE\n\n";
echo $reset;

echo $blanc;
echo "  Bienvenue dans la Salle Internet !\n\n";
echo "  Remontez aux origines du Web et decouvrez\n";
echo "  les inventions qui ont revolutionne les\n";
echo "  communications et connecte l'humanite.\n";
echo $reset;

// ==========================================
// SCHEMA RESEAU
// ==========================================
echo "\n" . $cyan . $gras;
echo "       TOPOLOGIE DES INNOVATIONS\n";
echo $reset;

echo $bleu;
echo "              [ INTERNET ]\n";
echo "                   |\n";
echo "          +--------+--------+\n";
echo "          |        |        |\n";
echo "       [WEB]   [RESEAUX] [DONNEES]\n";
echo "          |        |        |\n";
echo "          +--------+--------+\n";
echo "                   |\n";
echo "             [ HUMANITE ]\n";
echo $reset . "\n";

// ==========================================
// LISTE DES REUSSITES
// ==========================================
if (!empty($reussitesSalleInternet)) {

    $numero = 1;

    foreach ($reussitesSalleInternet as $reussite) {

        echo $vert . $gras;
        echo "  >> NOEUD " . str_pad($numero, 2, "0", STR_PAD_LEFT) . " : ";
        echo strtoupper($reussite->getTitre()) . "\n";
        echo $reset;

        echo $gris . "  ------------------------------------------\n";
        echo $reset;

        echo $jaune . $gras . "  CREATEUR / INVENTEUR\n" . $reset;
        echo "  " . $reussite->getInventeur() . "\n\n";

        echo $cyan . $gras . "  INFORMATIONS DU RESEAU\n" . $reset;
        echo "  " . $reussite->getLegende() . "\n\n";

        echo $bleu;
        echo "  [======================================]\n\n";
        echo $reset;

        $numero++;
    }

} else {

    echo $jaune . $gras;
    echo "  [!] AUCUN NOEUD DETECTE\n";
    echo $reset;
    echo "  Aucune reussite n'est disponible dans cette salle.\n\n";
}

// ==========================================
// FIN DE LA CONNEXION
// ==========================================
echo $cyan . $gras;
echo "  ==========================================\n";
echo "           FIN DE L'EXPLORATION WEB\n";
echo "  ==========================================\n";
echo $reset;

echo $vert . "\n  [OK] DECONNEXION REUSSIE\n";
echo "  MERCI D'AVOIR VISITE LA SALLE INTERNET !\n\n";
echo $reset;

echo $gris;
echo "  MODULE : HISTOIRE D'INTERNET\n";
echo "  RESEAU : OPERATIONNEL\n";
echo "  MODE : TERMINAL / CURL\n\n";
echo $reset;
