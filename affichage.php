<?php 
spl_autoload_register(function($class) {
    require_once __DIR__ . "/classes/" . $class . ".php";
});

try {
    // Connexion à la base de données
    $connexion = new Connexion();
    $co = $connexion->getConnexion();

    $facture = new Facture();

    $res = $facture->afficher($co);
}catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des factures</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Liste des factures</h2>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID Facture</th>
        <th>Client</th>
        <th>Date Facture</th>
        <th>Mode Paiement</th>
        <th>Date Échéance</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    <?php foreach ($res as $f) { ?>

    <tr>
        <td><?= htmlspecialchars($f['id_facture']) ?></td>

        <td>
            <?= htmlspecialchars($f['nom'] . " " . $f['prenom']) ?>
        </td>

        <td><?= htmlspecialchars($f['date_facture']) ?></td>

        <td><?= htmlspecialchars($f['mode_paiement']) ?></td>

        <td>
            <?= htmlspecialchars($f['date_echeance'] ?? '') ?>
        </td>

        <td>
            <?= number_format((float)($f['total'] ?? 0), 2) ?> DH
        </td>

        <td>
            <a href="modifier_facture.php?id=<?= htmlspecialchars($f['id_facture']) ?>">
                Modifier
            </a>
        </td>
        <td>
            <a href="detail_facture.php?id=<?= htmlspecialchars($f['id_facture']) ?>">
                Voir détail
            </a>
        </td>
    </tr>

    <?php } ?>

</table>
<br><br>
<a href="index.php">Retour à l'accueil</a>
</body>
</html>