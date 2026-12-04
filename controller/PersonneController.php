
<?php

class PersonneController
{
    private $manager;

    public function __construct()
    {
        $this->manager = new PersonneManager();
    }

    public function afficherPersonnes()
    {
        $personnes = $this->manager->getPersonnes();
        require "view/personne/liste.php";
    }

    public function ajouterPersonne()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->manager->ajouterPersonne(
                trim($_POST['nom']),
                trim($_POST['prenom']),
                $_POST['date_naissance']
            );

            header("Location: index.php?controller=personne&action=afficherPersonnes");
            exit;
        }

        require "view/personne/ajouter.php";
    }

    public function supprimerPersonne()
    {
        if (isset($_GET['id'])) {
            $this->manager->supprimerPersonne((int) $_GET['id']);
        }

        header("Location: index.php?controller=personne&action=afficherPersonnes");
        exit;
    }
}
