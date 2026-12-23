    <?php  

spl_autoload_register(function($class) {
    require_once __DIR__ . "/../classes/" . $class . ".php";
});
try {
        $conn = new Connexion();
        $co = $conn -> getConnexion();

                $client = new Client();
    if (isset($_GET['id'])) {

        $id = $_GET['id'];

        $sql = "SELECT * FROM client WHERE id_client = ?";
        $stmt = $co->prepare($sql);
        $stmt->execute([$id]);

        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$client) {
            die("Client introuvable");
        }

    } else {
        die("ID client manquant");
    }

if (isset($_POST['modifier'])) {
        $nom = $_POST["nom"];
        $prenom = $_POST["prenom"];
        // $id = $_POST["id_client"];

        $client = new Client($id, $nom, $prenom);


    
        $client->modifier($co);
    }

    

} catch (Exception $e) {

    echo "Erreur : " . $e->getMessage();

}

            ?>
            <head>
                    <link rel="stylesheet" href="../style.css">

            </head>
    <form method="POST">

    ID Client :
    <input type="number" name="id_client" required>
    <br><br>

    Nom :
    <input type="text" name="nom" required>
    <br><br>

    Prénom :
    <input type="text" name="prenom" required>
    <br><br>

    <button type="submit" name="modifier">Modifier</button>
    
<br><br>
<a href="../index.php">Retour à l'accueil</a>
</form>
    <?php  

        
    ?>