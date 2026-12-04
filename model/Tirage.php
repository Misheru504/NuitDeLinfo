
<?php

class Tirage
{
    private $id;
    private $id_porte;
    private $date_tirage;
    private $forceTirage;
    private $id_personne;
    private $sensTirage;

    public function __construct($id, $id_porte, $date_tirage, $forceTirage, $id_personne, $sensTirage)
    {
        $this->id = $id;
        $this->id_porte = $id_porte;
        $this->date_tirage = $date_tirage;
        $this->forceTirage = $forceTirage;
        $this->id_personne = $id_personne;
        $this->sensTirage = $sensTirage;
    }

    public function getId() { return $this->id; }
    public function getIdPorte() { return $this->id_porte; }
    public function getDateTirage() { return $this->date_tirage; }
    public function getForceTirage() { return $this->forceTirage; }
    public function getIdPersonne() { return $this->id_personne; }
    public function getSensTirage() { return $this->sensTirage; }
}
