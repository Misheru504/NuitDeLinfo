
<?php

class PorteManager
{
    private $db;

    public function __construct()
    {
        $this->db = (new DbManager())->getConnexion();
    }

    public function getPortes()
    {
        $sql = "SELECT * FROM Porte ORDER BY nom";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterPorte($nom, $latitude, $longitude, $sensTirage)
    {
        $sql = "INSERT INTO Porte
                (nom, latitude, longitude, sensTirage)
                VALUES (:nom, :latitude, :longitude, :sensTirage)";

        $requete = $this->db->prepare($sql);

        return $requete->execute([
            ':nom' => $nom,
            ':latitude' => $latitude,
            ':longitude' => $longitude,
            ':sensTirage' => $sensTirage
        ]);
    }

    public function getPorteById($id)
{
    $sql = "SELECT * FROM Porte WHERE id = :id";

    $requete = $this->db->prepare($sql);
    $requete->execute([':id' => $id]);

    return $requete->fetch(PDO::FETCH_ASSOC);
}
}
