
<?php
header('Content-Type: text/plain; charset=UTF-8');

// ==========================================
// PALETTE DE COULEURS
// ==========================================
$cyan   = "\033[96m";
$bleu   = "\033[94m";
$vert   = "\033[92m";
$jaune  = "\033[93m";
$violet = "\033[95m";
$rouge  = "\033[91m";
$blanc  = "\033[97m";
$gris   = "\033[90m";
$gras   = "\033[1m";
$reset  = "\033[0m";

// ==========================================
// EN-TÊTE DU MUSÉE
// ==========================================
echo "\n";

echo $cyan . $gras;
echo "  ███╗   ███╗██╗   ██╗███████╗███████╗ ███████╗\n";
echo "  ████╗ ████║██║   ██║██╔════╝██╔════╝ ██╔════╝\n";
echo "  ██╔████╔██║██║   ██║███████╗█████╗   █████╗  \n";
echo "  ██║╚██╔╝██║██║   ██║╚════██║██╔══╝   ██╔══╝  \n";
echo "  ██║ ╚═╝ ██║╚██████╔╝███████║███████╗ ███████╗\n";
echo "  ╚═╝     ╚═╝ ╚═════╝ ╚══════╝╚══════╝ ╚══════╝\n";
echo $reset;


echo $violet . $gras;
echo "          DES RÉUSSITES\n";
echo $reset;

echo $gris . "  ----------------------------------------\n";
echo $reset;

echo $jaune . $gras;
echo "       [ EXPOSITION : HUMANITÉ & FUTUR ]\n";
echo $reset;

echo $gris . "  ----------------------------------------\n\n";
echo $reset;

// ==========================================
// MESSAGE DE BIENVENUE
// ==========================================
echo $vert . $gras . "  >>> CONNEXION AU MUSEE ETABLIE <<<\n\n" . $reset;

echo $blanc;
echo "  Bienvenue dans le Musée des Réussites !\n\n";
echo "  Explorez les grandes inventions de l'Homme,\n";
echo "  les innovations qui transforment notre monde\n";
echo "  et les technologies qui dessinent notre avenir.\n";
echo $reset;

echo "\n" . $cyan . $gras;
echo "  +----------------------------------------+\n";
echo "  |             PLAN DU MUSEE              |\n";
echo "  +----------------------------------------+\n";
echo $reset . "\n";

// ==========================================
// SALLE 1 : ESPACE
// ==========================================
echo $violet . $gras . "  [01] SALLE ESPACE\n" . $reset;
echo $gris . "  ------------------------------------------\n" . $reset;
echo "  Explorez la conquete spatiale et ses grandes\n";
echo "  avancees, des premiers pas dans l'espace\n";
echo "  jusqu'aux missions du futur.\n\n";
echo $cyan . "  > ACCEDER A LA SALLE :\n" . $reset;
echo $vert . "  curl.exe \"http://localhost/NuitDeLinfo/Salle-Espace\"\n" . $reset;
echo "\n";

// ==========================================
// SALLE 2 : INTERNET
// ==========================================
echo $bleu . $gras . "  [02] SALLE INTERNET\n" . $reset;
echo $gris . "  ------------------------------------------\n" . $reset;
echo "  Decouvrez la naissance du Web, les reseaux\n";
echo "  et les innovations qui connectent le monde.\n\n";
echo $cyan . "  > ACCEDER A LA SALLE :\n" . $reset;
echo $vert . "  curl.exe \"http://localhost/NuitDeLinfo/Salle-Internet\"\n" . $reset;
echo "\n";

// ==========================================
// SALLE 3 : SANTE ET ENERGIE
// ==========================================
echo $jaune . $gras . "  [03] SALLE SANTE & ENERGIE\n" . $reset;
echo $gris . "  ------------------------------------------\n" . $reset;
echo "  Plongez dans les progres medicaux et les\n";
echo "  nouvelles solutions energetiques de demain.\n\n";
echo $cyan . "  > ACCEDER A LA SALLE :\n" . $reset;
echo $vert . "  curl.exe \"http://localhost/NuitDeLinfo/Salle-Sante-Energie\"\n" . $reset;
echo "\n";

// ==========================================
// SALLE 4 : NEURALINK
// ==========================================
echo $rouge . $gras . "  [04] NEURALINK\n" . $reset;
echo $gris . "  ------------------------------------------\n" . $reset;
echo "  Explorez les interfaces cerveau-machine\n";
echo "  et les nouvelles frontieres entre l'Homme\n";
echo "  et la technologie.\n\n";
echo $cyan . "  > ACCEDER A LA SALLE :\n" . $reset;
echo $vert . "  curl.exe \"http://localhost/NuitDeLinfo/Salle-Neuralink\"\n" . $reset;
echo "\n";

// ==========================================
// PIED DE PAGE
// ==========================================
echo $cyan . $gras;
echo "  +----------------------------------------+\n";
echo "  |          FIN DE LA PRESENTATION        |\n";
echo "  +----------------------------------------+\n";
echo $reset;

echo $jaune . "\n  >> MERCI DE VISITER NOTRE MUSEE ! <<\n\n" . $reset;

echo $gris . "  SYSTEME : OPERATIONNEL\n";
echo "  EXPOSITION : 4 SALLES DISPONIBLES\n";
echo "  MODE : TERMINAL / CURL\n\n" . $reset;
echo "  SIIOKAWA \n";
echo "  michelange.griso@gmail.com\n";
