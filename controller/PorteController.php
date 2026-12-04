
<?php

class PorteController
{
    public static function afficherPortes($params)
    {
        $manager = new PorteManager();
        $portes = $manager->getPortes();

        require ROOT_PATH . '/view/porte/liste.php';
    }

    public static function ajouterPorte($params)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $manager = new PorteManager();

            $sens = $_POST['sensTirage'] ?? '';

            if (!in_array($sens, ['tirer', 'pousser'], true)) {
                die("Sens de tirage invalide.");
            }

            $manager->ajouterPorte(
                trim($_POST['nom']),
                $_POST['latitude'],
                $_POST['longitude'],
                $sens
            );

            header('Location: ' . BASE_URL .
                '/index.php?controller=Porte&action=afficherPortes');
            exit;
        }

        require ROOT_PATH . '/view/porte/ajouter.php';
    }

    public static function jouer($params)
{
    $porteManager = new PorteManager();
    $tirageManager = new TirageManager();
    $personneManager = new PersonneManager();

    $portes = $porteManager->getPortes();
    $personnes = $personneManager->getPersonnes();

    if (empty($portes)) {
        die("Aucune porte enregistrée.");
    }

    $idPorte = $portes[0]['id'];
    $porte = $porteManager->getPorteById($idPorte);

    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (
            !isset($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            die("Requête invalide.");
        }

        $idPersonne = (int) ($_POST['id_personne'] ?? 0);
        $sens = $_POST['sensTirage'] ?? '';

        if (!in_array($sens, ['tirer', 'pousser'], true)) {
            die("Sens de tirage invalide.");
        }

        $personneExiste = false;

        foreach ($personnes as $personne) {
            if ((int) $personne['id'] === $idPersonne) {
                $personneExiste = true;
                break;
            }
        }

        if (!$personneExiste) {
            die("Personne invalide.");
        }

        $tirageManager->ajouterTirage(
            $idPorte,
            date('Y-m-d'),
            0,
            $idPersonne,
            $sens
        );

        if ($sens === $porte['sensTirage']) {
            $message = "Bravo ! Tu as trouvé le bon sens !";
        } else {
            $message = "Bien essayé... Tu t'es fait avoir !";
        }
    }

    $nombreTrolles = $tirageManager->compterPersonnesTrollees();

    require ROOT_PATH . '/view/porte/jeu.php';
}
}
