
<?php

class PersonneController
{
    public static function afficherPersonnes($params)
    {
        $manager = new PersonneManager();
        $personnes = $manager->getPersonnes();

        require ROOT_PATH . '/view/personne/liste.php';
    }

    public static function ajouterPersonne($params)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $manager = new PersonneManager();

            $manager->ajouterPersonne(
                trim($_POST['nom']),
                trim($_POST['prenom']),
                $_POST['date_naissance']
            );

            header('Location: ' . BASE_URL .
                '/index.php?controller=Personne&action=afficherPersonnes');
            exit;
        }

        require ROOT_PATH . '/view/personne/ajouter.php';
    }

    public static function supprimerPersonne($params)
    {
        if (isset($params['id'])) {

            $manager = new PersonneManager();
            $manager->supprimerPersonne((int)$params['id']);
        }

        header('Location: ' . BASE_URL .
            '/index.php?controller=Personne&action=afficherPersonnes');
        exit;
    }
}
