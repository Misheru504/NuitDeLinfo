
<?php

class TirageManager
{
    private $db;

    public function __construct()
    {
        $this->db = (new DbManager())->getConnexion();
    }

    public function getTirages()
    {
        $sql = "SELECT T.*, P.nom, P.prenom, Po.nom AS nom_porte
                FROM Tirage T
                INNER JOIN Personne P ON T.id_personne = P.id
                INNER JOIN Porte Po ON T.id_porte = Po.id
                ORDER BY T.date_tirage DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterTirage($id_porte, $date_tirage, $forceTirage, $id_personne, $sensTirage)
    {
        $sql = "INSERT INTO Tirage
                (id_porte, date_tirage, forceTirage, id_personne, sensTirage)
                VALUES (:id_porte, :date_tirage, :forceTirage, :id_personne, :sensTirage)";

        $requete = $this->db->prepare($sql);

        return $requete->execute([
            ':id_porte' => $id_porte,
            ':date_tirage' => $date_tirage,
            ':forceTirage' => $forceTirage,
            ':id_personne' => $id_personne,
            ':sensTirage' => $sensTirage
        ]);
    }

    public function compterPassages()
    {
        $sql = "SELECT COUNT(*) FROM Tirage";
        return $this->db->query($sql)->fetchColumn();
    }


public function compterPersonnesTrollees()
{
    $sql = "SELECT COUNT(DISTINCT T.id_personne)
            FROM Tirage T
            INNER JOIN Porte P ON T.id_porte = P.id
            WHERE T.sensTirage <> P.sensTirage";

    return $this->db->query($sql)->fetchColumn();
}

}
