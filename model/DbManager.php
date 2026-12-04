
<?php

class DbManager
{
    private $connexion;

    public function __construct()
    {
        $host = "localhost";
        $dbname = "bdd_door";
        $user = "root";
        $password = "";

        try {
            $this->connexion = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $password
            );

            $this->connexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
        }
        catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    public function getConnexion()
    {
        return $this->connexion;
    }
}
