
<?php

class PorteController
{
    private $manager;

    public function __construct()
    {
        $this->manager = new PorteManager();
    }

    public function afficherPortes()
    {
        $portes = $this->manager->getPortes();
        require "view/porte/liste.php";
    }

    public function ajouterPorte()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sens = $_POST['sensTirage'] ?? '';

            if (!in_array($sens, ['tirer', 'pousser'], true)) {
                die("Sens de tirage invalide.");
            }

            $this->manager->ajouterPorte(
                trim($_POST['nom']),
                $_POST['latitude'],
                $_POST['longitude'],
                $sens
            );

            header("Location: index.php?controller=porte&action=afficherPortes");
            exit;
        }

        require "view/porte/ajouter.php";
    }
}
