<?php

spl_autoload_register(function($class) {
    require_once __DIR__ . "/classes/" . $class . ".php";
});

try {
    $connexion = new Connexion();
    $co = $connexion->getConnexion();

    $sql = "SELECT * FROM client";
    $stmt = $co->prepare($sql);
    $stmt->execute();

    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_POST['ajouter'])) {

        $date_facture = $_POST['date_facture'];
        $mode_paiement = $_POST['mode_paiement'];
        $date_echeance = !empty($_POST['date_echeance'])
            ? $_POST['date_echeance']
            : null;
        $id_client = $_POST['id_client'];

        $facture = new Facture(
            null,
            $date_facture,
            $mode_paiement,
            $date_echeance,
            $id_client
        );

        $facture->ajouter($co);


        header("Location: ajoute_facture.php");
        exit;  
        // echo "Facture ajoutée avec succès !";
    }

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une facture</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Ajouter une facture</h2>

<form method="POST">

    <label>Date de facture :</label>
    <input type="date" name="date_facture" required>
    <br><br>

    <label>Client :</label>
    <select name="id_client" required>
        <option value="">Choisir un client</option>

        <?php foreach ($clients as $client) { ?>
            <option value="<?= htmlspecialchars($client['id_client']) ?>">
                <?= htmlspecialchars($client['nom'] . " " . $client['prenom']) ?>
            </option>
        <?php } ?>

    </select>
    <br><br>

    <label>Mode de paiement :</label>
    <select name="mode_paiement" id="mode_paiement" required>
        <option value="">Choisir</option>
        <option value="Cash">Cash</option>
        <option value="Differe">Différé</option>
    </select>
    <br><br>

    <div id="echeance">
        <label>Date d'échéance :</label>
        <input type="date" name="date_echeance">
    </div>

    <br>

    <button type="submit" name="ajouter">Ajouter la facture</button>
    <br><br>
<a href="index.php">Retour à l'accueil</a>

</form>

<script>
document.getElementById("mode_paiement").addEventListener("change", function() {

    let echeance = document.getElementById("echeance");

    if (this.value === "Differe") {
        echeance.style.display = "block";
    } else {
        echeance.style.display = "none";
    }

});
</script>

</body>
</html>