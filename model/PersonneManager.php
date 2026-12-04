
<?php

class PersonneManager
{
    private $db;

    public function __construct()
    {
        $this->db = (new DbManager())->getConnexion();
    }

    public function getPersonnes()
    {
        $sql = "SELECT * FROM Personne ORDER BY nom";
        $requete = $this->db->query($sql);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ajouterPersonne($nom, $prenom, $date_naissance)
    {
        $sql = "INSERT INTO Personne (nom, prenom, date_naissance)
                VALUES (:nom, :prenom, :date_naissance)";

        $requete = $this->db->prepare($sql);

        return $requete->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':date_naissance' => $date_naissance
        ]);
    }

    public function supprimerPersonne($id)
    {
        $sql = "DELETE FROM Personne WHERE id = :id";
        $requete = $this->db->prepare($sql);

        return $requete->execute([':id' => $id]);
    }
}
