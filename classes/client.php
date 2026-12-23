<?php   
class Client {

    private $id_client;
    private $nom;
    private $prenom;

    public function __construct($id_client = null, $nom = null, $prenom = null) {
        $this->id_client = $id_client;
        $this->nom = $nom;
        $this->prenom = $prenom;
    }
    public function ajouter($conn) {

        $sql = "INSERT INTO client (nom, prenom)
                VALUES (?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$this->nom, $this->prenom]);

        echo "Client ajouté avec succès";
    }

    public function supprimer($conn){
        $sql = "DELETE FROM client
                WHERE id_client = ?";

        $stmt = $conn->prepare($sql);
        $stmt->execute([$this->id_client]);
    }
    public function modifier($conn){
        $sql = "UPDATE client SET nom = ?, prenom= ? where id_client = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$this->nom, $this->prenom, $this->id_client]);
    }
    public function afficher($conn){
        $sql = "SELECT * from client";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}

?>