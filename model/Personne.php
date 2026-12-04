
<?php

class Personne
{
    private $id;
    private $nom;
    private $prenom;
    private $date_naissance;

    public function __construct($id, $nom, $prenom, $date_naissance)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
    }

    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getPrenom() { return $this->prenom; }
    public function getDateNaissance() { return $this->date_naissance; }
}
