<?php
spl_autoload_register(function($class) {
    require_once __DIR__ . "/../classes/" . $class . ".php";
});


try {
        $conn = new Connexion();
        $co = $conn -> getConnexion();

                $client = new Client();


    if (isset($_POST['ajouter'])) {
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];

        $client = new Client(null, $nom, $prenom);

        $client->ajouter($co);
    }
    if (isset($_POST['afficher'])) {
        $res = $client->afficher($co);
    }  

} catch (Exception $e) {

    echo "Erreur : " . $e->getMessage();

}
?>
<head>
    <link rel="stylesheet" href="../style.css">
</head>
<form method="POST">

    Nom :
    <input type="text" name="nom" required>
    <br><br>

    Prénom :
    <input type="text" name="prenom" required>
    <br><br>

    <button type="submit" name="ajouter">Ajouter</button>
    
</form>
<form method="POST">
    <button type="submit" name="afficher">afficher</button>
    <br><br>
<a href="../index.php">Retour à l'accueil</a>
</form>

<?php  





if (isset($_POST['afficher'])) {
?>
<h2>Liste des clients</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>modification</th>
        <th>suprimmer</th>
    </tr>

    <?php foreach ($res as $row) { ?>

        <tr>
            <td><?= htmlspecialchars($row['id_client']) ?></td>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['prenom']) ?></td>
            <td>
                <a href="modifier_client.php?id=<?= $row['id_client'] ?>">
                    Modifier
                </a>
            </td>
            <td>
    <a href="supprimer_client.php?id=<?= $row['id_client'] ?>"
        onclick="return confirm('Voulez-vous vraiment supprimer ce client ?')">
        Supprimer
    </a>
</td>
        </tr>

    <?php } ?>

</table>
    <?php  
    }

        ?>