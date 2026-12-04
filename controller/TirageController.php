
<?php

class TirageController
{
    public static function afficherTirages($params)
    {
        $manager = new TirageManager();
        $tirages = $manager->getTirages();

        require ROOT_PATH . '/view/tirage/historique.php';
    }

    public static function ajouterTirage($params)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $sens = $_POST['sensTirage'] ?? '';

            if (!in_array($sens, ['tirer', 'pousser'], true)) {
                die("Sens de tirage invalide.");
            }

            $manager = new TirageManager();

            $manager->ajouterTirage(
                (int) $_POST['id_porte'],
                $_POST['date_tirage'],
                (float) $_POST['forceTirage'],
                (int) $_POST['id_personne'],
                $sens
            );

            header('Location: ' . BASE_URL .
                '/index.php?controller=Tirage&action=afficherTirages');
            exit;
        }

        $personneManager = new PersonneManager();
        $porteManager = new PorteManager();

        $personnes = $personneManager->getPersonnes();
        $portes = $porteManager->getPortes();

        require ROOT_PATH . '/view/tirage/ajouter.php';
    }
}
