<?php
class Connexion {
    private $conn;

    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=localhost;dbname=facturation",
                "root",
                ""
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // echo "Connexion réussie";

        } catch (Exception $e) {
            die("Erreur : " . $e->getMessage());
        }
    }

    public function getConnexion() {
        return $this->conn;
    }
}
?>