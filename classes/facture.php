<?php
class Facture{
    private $id_facture;
    private $date_facture;
    private $mode_paiement;
    private $date_echeance;
    private $id_client;
    
        public function __construct($id_facture = null, $date_facture = null, 
        $mode_paiement= null, $date_echeance= null, $id_client= null, ){
            $this ->id_facture = $id_facture;
            $this ->date_facture = $date_facture;
            $this-> mode_paiement = $mode_paiement;
            $this->date_echeance = $date_echeance;
            $this->id_client= $id_client;
            
        }
        public function ajouter($conn){
            $sql = "INSERT INTO facture(date_facture, mode_paiement, date_echeance, id_client)
            values (?, ? , ?, ?)";
            $stmt = $conn -> prepare($sql);
            $stmt-> execute([$this->date_facture, $this->mode_paiement, $this->date_echeance, $this->id_client]);
        }
        
        public function modifier($conn) {
    $sql = "UPDATE facture
            SET date_facture = ?,
                mode_paiement = ?,
                date_echeance = ?,
                id_client = ?
            WHERE id_facture = ?";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $this->date_facture,
        $this->mode_paiement,
        $this->date_echeance,
        $this->id_client,
        $this->id_facture
    ]);
}

public function afficher($conn) {

    $sql = "SELECT  f.id_facture, f.date_facture, f.mode_paiement, f.date_echeance, f.id_client, c.nom, c.prenom,
                SUM(df.quantite * df.prix_unitaire) AS total
            FROM facture f
            INNER JOIN client c ON f.id_client = c.id_client
            LEFT JOIN detail_facture df ON f.id_facture = df.id_facture
            GROUP BY 
                f.id_facture,
                f.date_facture,
                f.mode_paiement,
                f.date_echeance,
                f.id_client,
                c.nom,
                c.prenom";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function afficherDetail($conn, $id_facture) {

    $sql = "SELECT
                f.id_facture,
                f.date_facture,
                f.mode_paiement,
                f.date_echeance,
                c.nom,
                c.prenom,
                a.designation,
                df.quantite,
                df.prix_unitaire,
                (df.quantite * df.prix_unitaire) AS montant
            FROM facture f
            INNER JOIN client c
                ON f.id_client = c.id_client
            LEFT JOIN detail_facture df
                ON f.id_facture = df.id_facture
            LEFT JOIN article a
                ON df.id_article = a.id_article
            WHERE f.id_facture = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$id_facture]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    }