<?php
header('Content-Type: text/plain; charset=UTF-8');

// Couleurs du terminal
$vert = "\033[92m";
$jaune = "\033[93m";
$cyan = "\033[96m";
$blanc = "\033[97m";
$gris = "\033[90m";
$gras = "\033[1m";
$reset = "\033[0m";

echo $vert . $gras;
echo "  ███████╗ █████╗ ███╗   ██╗████████╗███████╗\n";
echo "  ██╔════╝██╔══██╗████╗  ██║╚══██╔══╝██╔════╝\n";
echo "  ███████╗███████║██╔██╗ ██║   ██║   █████╗  \n";
echo "  ╚════██║██╔══██║██║╚██╗██║   ██║   ██╔══╝  \n";
echo "  ███████║██║  ██║██║ ╚████║   ██║   ███████╗\n";
echo "  ╚══════╝╚═╝  ╚═╝╚═╝  ╚═══╝   ╚═╝   ╚══════╝\n";
echo $jaune;
echo "       S A N T É   &   É N E R G I E\n";
echo $reset;

echo $gris . "  +------------------------------------------+\n";
echo "  | " . $vert . "SYSTEME MEDICAL & ENERGETIQUE : ACTIF" . $gris . "   |\n";
echo "  | " . $jaune . "ANALYSE DES INNOVATIONS : EN COURS" . $gris . "     |\n";
echo "  +------------------------------------------+\n\n";
echo $reset;

echo $blanc . $gras . "  BIENVENUE DANS LE CENTRE DE RECHERCHE\n" . $reset;
echo "  Explorez les grandes avancees scientifiques\n";
echo "  dans les domaines de la sante et de l'energie.\n\n";

if (!empty($reussitesSalleSanteEnergie)) {
    $numero = 1;

    foreach ($reussitesSalleSanteEnergie as $reussite) {

        echo $vert . "  [DOSSIER MEDICAL / ENERGETIQUE N°" . str_pad($numero, 2, "0", STR_PAD_LEFT) . "]\n";
        echo "  ==========================================\n" . $reset;

        echo $jaune . "  > " . strtoupper($reussite->getTitre()) . "\n" . $reset;

        echo $cyan . "  Chercheur / Inventeur : " . $reussite->getInventeur() . "\n" . $reset;

        echo $blanc . "  Rapport scientifique :\n";
        echo "  " . $reussite->getLegende() . "\n\n" . $reset;

        $numero++;
    }
} else {
    echo $jaune . "  [!] AUCUNE INNOVATION RECENSÉE\n\n" . $reset;
}

echo $gris . "  ------------------------------------------\n";
echo $vert . "  ANALYSE TERMINÉE - FIN DE LA VISITE\n";
echo $gris . "  CENTRE SANTÉ & ÉNERGIE // DÉCONNEXION...\n";
echo "  ------------------------------------------\n" . $reset;
?>