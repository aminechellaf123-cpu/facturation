<?php

spl_autoload_register(function($class) {
    require_once __DIR__ . "/classes/" . $class . ".php";
});

try {

    $connexion = new Connexion();
    $co = $connexion->getConnexion();

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        die("Identifiant invalide.");
    }

    $sql = "SELECT * FROM facture WHERE id_facture = ?";
    $stmt = $co->prepare($sql);
    $stmt->execute([$id]);

    $f = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$f) {
        die("Facture introuvable.");
    }

    $sql = "SELECT * FROM client";
    $stmt = $co->prepare($sql);
    $stmt->execute();

    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_POST['modifier'])) {

        $date_facture = $_POST['date_facture'];
        $mode_paiement = $_POST['mode_paiement'];

        $date_echeance = !empty($_POST['date_echeance'])
            ? $_POST['date_echeance']
            : null;

        $id_client = $_POST['id_client'];

        if ($mode_paiement == "Differe" && empty($date_echeance)) {
            die("La date d'échéance est obligatoire.");
        }

        $facture = new Facture(
            $id,
            $date_facture,
            $mode_paiement,
            $date_echeance,
            $id_client
        );

        $facture->modifier($co);

        header("Location: affichage.php");
        exit;
    }

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier facture</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Modifier une facture</h2>

<form method="POST">

    <label>Date facture :</label>

    <input type="date" name="date_facture"
        value="<?= htmlspecialchars($f['date_facture']) ?>" required>

    <br><br>

    <label>Client :</label>

    <select name="id_client" required>

        <?php foreach ($clients as $client) { ?>

            <option value="<?= htmlspecialchars($client['id_client']) ?>"
                <?= $client['id_client'] == $f['id_client'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($client['nom'] . " " . $client['prenom']) ?>

            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Mode de paiement :</label>

    <select name="mode_paiement" id="mode_paiement" required>

        <option value="Cash"
            <?= $f['mode_paiement'] == 'Cash' ? 'selected' : '' ?>>
            Cash
        </option>

        <option value="Differe"
            <?= $f['mode_paiement'] == 'Differe' ? 'selected' : '' ?>>
            Différé
        </option>

    </select>

    <br><br>

    <div id="echeance">

        <label>Date échéance :</label>

        <input type="date" name="date_echeance"
            value="<?= htmlspecialchars($f['date_echeance'] ?? '') ?>">

    </div>

    <br>

    <button type="submit" name="modifier">Modifier</button>

</form>

<br>

<a href="affichage.php">Retour à la liste des factures</a>

<script>

document.getElementById("mode_paiement").addEventListener("change", function() {

    let echeance = document.getElementById("echeance");

    if (this.value === "Differe") {
        echeance.style.display = "block";
    } else {
        echeance.style.display = "none";
    }

});

document.getElementById("mode_paiement").dispatchEvent(new Event("change"));

</script>

</body>
</html>