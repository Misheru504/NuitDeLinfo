
<?php

class TirageController
{
    private $manager;

    public function __construct()
    {
        $this->manager = new TirageManager();
    }

    public function afficherTirages()
    {
        $tirages = $this->manager->getTirages();
        require "view/tirage/historique.php";
    }

    public function ajouterTirage()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sens = $_POST['sensTirage'] ?? '';

            if (!in_array($sens, ['tirer', 'pousser'], true)) {
                die("Sens de tirage invalide.");
            }

            $this->manager->ajouterTirage(
                (int) $_POST['id_porte'],
                $_POST['date_tirage'],
                (float) $_POST['forceTirage'],
                (int) $_POST['id_personne'],
                $sens
            );

            header("Location: index.php?controller=tirage&action=afficherTirages");
            exit;
        }

        $personneManager = new PersonneManager();
        $porteManager = new PorteManager();

        $personnes = $personneManager->getPersonnes();
        $portes = $porteManager->getPortes();

        require "view/tirage/ajouter.php";
    }
}
