<?php

class DetailFacture {
    private $id_facture;
    private $id_article;
    private $quantite;
    private $prix_unitaire;

    public function __construct($id_facture, $id_article, $quantite, $prix_unitaire) {
        $this->id_facture = $id_facture;
        $this->id_article = $id_article;
        $this->quantite = $quantite;
        $this->prix_unitaire = $prix_unitaire;
    }

    public function ajouter($conn) {
    $sql = "INSERT INTO detail_facture
            (id_facture, id_article, quantite, prix_unitaire)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $this->id_facture,
        $this->id_article,
        $this->quantite,
        $this->prix_unitaire
    ]);
}

}