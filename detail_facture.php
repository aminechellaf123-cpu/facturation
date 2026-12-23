<?php

spl_autoload_register(function($class) {
    require_once __DIR__ . "/classes/" . $class . ".php";
});

try {
    $connexion = new Connexion();
    $co = $connexion->getConnexion();

    if (isset($_GET['id'])) {

        $id_facture = $_GET['id'];

        $facture = new Facture();

        $details = $facture->afficherDetail($co, $id_facture);

        if (empty($details)) {
            die("Facture introuvable.");
        }

    } else {
        die("Identifiant de facture manquant.");
    }

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail facture</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Facture N° <?= htmlspecialchars($details[0]['id_facture']) ?></h2>

<p>
    <strong>Client :</strong>
    <?= htmlspecialchars($details[0]['nom'] . " " . $details[0]['prenom']) ?>
</p>

<p>
    <strong>Date :</strong>
    <?= htmlspecialchars($details[0]['date_facture']) ?>
</p>

<p>
    <strong>Mode de paiement :</strong>
    <?= htmlspecialchars($details[0]['mode_paiement']) ?>
</p>

<table border="1" cellpadding="10">
    <tr>
        <th>Désignation</th>
        <th>Prix unitaire</th>
        <th>Quantité</th>
        <th>Montant</th>
    </tr>

    <?php
    $total = 0;

    foreach ($details as $d) {
        $total += $d['montant'];
    ?>
        <tr>
            <td><?= htmlspecialchars($d['designation'] ?? '') ?></td>
            <td><?= $d['prix_unitaire'] ?> DH</td>
            <td><?= $d['quantite'] ?></td>
            <td><?= $d['montant'] ?> DH</td>
        </tr>
    <?php } ?>

    <tr>
        <th colspan="3">Total général</th>
        <th><?= number_format($total, 2) ?> DH</th>
    </tr>
</table>

<br>

<a href="affichage.php">Retour aux factures</a>

</body>
</html>