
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
}
