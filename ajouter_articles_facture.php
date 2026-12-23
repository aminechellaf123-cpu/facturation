<?php

spl_autoload_register(function($class) {
    require_once __DIR__ . "/classes/" . $class . ".php";
});

try {

    $connexion = new Connexion();
    $co = $connexion->getConnexion();

    if (isset($_POST['ajouter'])) {

        $id_facture = $_POST['id_facture'];
        $id_article = $_POST['id_article'];
        $quantite = (int) $_POST['quantite'];

        if ($quantite <= 0) {
            die("Quantité invalide.");
        }

        $co->beginTransaction();

        $sql = "SELECT prix, quantite
                FROM article
                WHERE id_article = ?
                FOR UPDATE";

        $stmt = $co->prepare($sql);
        $stmt->execute([$id_article]);

        $article = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$article) {
            throw new Exception("Article introuvable.");
        }

        if ($quantite > $article['quantite']) {
            throw new Exception("Stock insuffisant.");
        }

        $prix_unitaire = $article['prix'];

        $detail = new DetailFacture(
            $id_facture,
            $id_article,
            $quantite,
            $prix_unitaire
        );

        $detail->ajouter($co);

        $sql = "UPDATE article
                SET quantite = quantite - ?
                WHERE id_article = ?";

        $stmt = $co->prepare($sql);
        $stmt->execute([$quantite, $id_article]);

        $co->commit();

        echo "Article ajouté à la facture avec succès !";
    }

    $sql = "SELECT id_facture FROM facture";
    $stmt = $co->prepare($sql);
    $stmt->execute();
    $factures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sql = "SELECT id_article, designation, prix, quantite
            FROM article";
    $stmt = $co->prepare($sql);
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {

    if (isset($co) && $co->inTransaction()) {
        $co->rollBack();
    }

    die("Erreur : " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un article à une facture</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Ajouter un article à une facture</h2>

<form method="POST">

    <label>Choisir une facture :</label>

    <select name="id_facture" required>

        <option value="">Choisir une facture</option>

        <?php foreach ($factures as $f) { ?>

            <option value="<?= htmlspecialchars($f['id_facture']) ?>">
                Facture N° <?= htmlspecialchars($f['id_facture']) ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Choisir un article :</label>

    <select name="id_article" required>

        <option value="">Choisir un article</option>

        <?php foreach ($articles as $a) { ?>

            <option value="<?= htmlspecialchars($a['id_article']) ?>">

                <?= htmlspecialchars($a['designation']) ?>

                - <?= htmlspecialchars($a['prix']) ?> DH

                (Stock : <?= htmlspecialchars($a['quantite']) ?>)

            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Quantité :</label>

    <input type="number" name="quantite" min="1" required>

    <br><br>

    <button type="submit" name="ajouter">
        Ajouter
    </button>

</form>

<br>

<a href="index.php">Retour à l'accueil</a>

</body>
</html>