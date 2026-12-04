
<?php

class Porte
{
    private $id;
    private $nom;
    private $latitude;
    private $longitude;
    private $sensTirage;

    public function __construct($id, $nom, $latitude, $longitude, $sensTirage)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->sensTirage = $sensTirage;
    }

    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getLatitude() { return $this->latitude; }
    public function getLongitude() { return $this->longitude; }
    public function getSensTirage() { return $this->sensTirage; }
}
