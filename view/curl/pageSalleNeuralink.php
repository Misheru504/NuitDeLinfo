
<?php
header('Content-Type: text/plain; charset=UTF-8');

// ==========================================
// PALETTE DU LABORATOIRE
// ==========================================
$cyan   = "\033[96m";
$bleu   = "\033[94m";
$vert   = "\033[92m";
$jaune  = "\033[93m";
$rose   = "\033[95m";
$blanc  = "\033[97m";
$gris   = "\033[90m";
$gras   = "\033[1m";
$reset  = "\033[0m";

// ==========================================
// IDENTITE VISUELLE : NEURALINK
// ==========================================
echo "\n";




echo $rose . $gras;
echo "███╗   ██╗███████╗██╗   ██╗██████╗  █████╗ ██╗     ██╗███╗   ██╗██╗  ██╗\n";
echo "████╗  ██║██╔════╝██║   ██║██╔══██╗██╔══██╗██║     ██║████╗  ██║██║ ██╔╝\n";
echo "██╔██╗ ██║█████╗  ██║   ██║██████╔╝███████║██║     ██║██╔██╗ ██║█████╔╝\n";
echo "██║╚██╗██║██╔══╝  ██║   ██║██╔══██╗██╔══██║██║     ██║██║╚██╗██║██╔═██╗\n";
echo "██║ ╚████║███████╗╚██████╔╝██║  ██║██║  ██║███████╗██║██║ ╚████║██║  ██╗\n";
echo "╚═╝  ╚═══╝╚══════╝ ╚═════╝ ╚═╝  ╚═╝╚═╝  ╚═╝╚══════╝╚═╝╚═╝  ╚═══╝╚═╝  ╚═╝\n";
echo $reset;




echo $cyan . $gras;
echo "              LABORATOIRE NEURALINK\n";
echo $reset;

echo $gris;
echo "  ==================================================\n";
echo $reset;

// ==========================================
// INITIALISATION DU LABORATOIRE
// ==========================================
echo $vert . $gras;
echo "  [OK] SYSTEME NEURONAL INITIALISE\n";
echo "  [OK] INTERFACE CERVEAU-MACHINE ACTIVE\n";
echo "  [OK] BASE DE DONNEES SCIENTIFIQUE CHARGEE\n\n";
echo $reset;

// ==========================================
// ONDE CEREBRALE
// ==========================================
echo $rose . $gras;
echo "              ACTIVITE NEURONALE\n";
echo $reset;

echo $cyan;
echo "       __    __      ___       __    __\n";
echo "  ____/  \\__/  \\____/   \\_____/  \\__/  \\____\n";
echo "           \\       /\\       /\n";
echo "            \\_____/  \\_____/\n";
echo $reset . "\n";

// ==========================================
// PRESENTATION
// ==========================================
echo $blanc;
echo "  Bienvenue dans le laboratoire Neuralink !\n\n";
echo "  Explorez les avancees des interfaces\n";
echo "  cerveau-machine et les nouvelles possibilites\n";
echo "  offertes par la connexion entre le cerveau\n";
echo "  humain et les technologies numeriques.\n";
echo $reset;

// ==========================================
// BASE DE DONNEES DES DECOUVERTES
// ==========================================
echo "\n" . $rose . $gras;
echo "  +----------------------------------------------+\n";
echo "  |          DOSSIERS DE RECHERCHE               |\n";
echo "  +----------------------------------------------+\n";
echo $reset . "\n";

if (!empty($reussitesSalleNeuralink)) {

    $numero = 1;

    foreach ($reussitesSalleNeuralink as $reussite) {

        echo $rose . $gras;
        echo "  [ DOSSIER NEURONAL N°" . str_pad($numero, 2, "0", STR_PAD_LEFT) . " ]\n";
        echo $reset;

        echo $cyan . $gras;
        echo "  " . strtoupper($reussite->getTitre()) . "\n";
        echo $reset;

        echo $gris;
        echo "  ----------------------------------------------\n";
        echo $reset;

        echo $jaune . $gras . "  CHERCHEUR / INVENTEUR\n" . $reset;
        echo "  " . $reussite->getInventeur() . "\n\n";

        echo $bleu . $gras . "  RAPPORT SCIENTIFIQUE\n" . $reset;
        echo "  " . $reussite->getLegende() . "\n\n";

        echo $rose;
        echo "  [ NEURONES CONNECTES ] - [ DONNEES ENREGISTREES ]\n";
        echo $reset;

        echo $gris . "  ................................................\n\n";
        echo $reset;

        $numero++;
    }

} else {

    echo $jaune . $gras;
    echo "  [!] AUCUN DOSSIER SCIENTIFIQUE DISPONIBLE\n";
    echo $reset;
    echo "  Aucune reussite n'est disponible dans cette salle.\n\n";
}

// ==========================================
// FERMETURE DU LABORATOIRE
// ==========================================
echo $rose . $gras;
echo "  +----------------------------------------------+\n";
echo "  |           FIN DES EXPERIENCES                |\n";
echo "  +----------------------------------------------+\n";
echo $reset;

echo $vert . "\n  [OK] SESSION SCIENTIFIQUE TERMINEE\n";
echo "  MERCI D'AVOIR VISITE LE LABORATOIRE NEURALINK !\n\n";
echo $reset;

echo $gris;
echo "  UNITE : NEUROTECHNOLOGIE\n";
echo "  INTERFACE : CERVEAU-MACHINE\n";
echo "  STATUT : OPERATIONNEL\n";
echo "  MODE : TERMINAL / CURL\n\n";
echo $reset;
