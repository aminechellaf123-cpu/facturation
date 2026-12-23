<?php

spl_autoload_register(function($class) {
    require_once __DIR__ . "/../classes/" . $class . ".php";
});

try {

    $conn = new Connexion();
    $co = $conn->getConnexion();

    $client = new Client();

    if (isset($_GET['id'])) {

        $id_client = $_GET['id'];
        $client = new Client($id_client);

        $client->supprimer($co);

        header("Location: ajoute_client.php");
        exit;
    }

} catch (Exception $e) {

    echo "Erreur : " . $e->getMessage();

}

?>
