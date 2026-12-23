<!DOCTYPE html>

<html lang="fr"> 
    <head>     
    <meta charset="UTF-8">     
<meta name="viewport" content="width=device-width, initial-scale=1.0">     
<title>Gestion de facturation</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f1f5f9;
        margin: 0;
        padding: 30px;
    }

    h1 {
        color: #0f172a;
        text-align: center;
    }

    h2 {
        color: #2563eb;
        margin-top: 30px;
    }

    .container {
        max-width: 750px;
        margin: 30px auto;
        background: white;
        padding: 30px;
        border-radius: 12px;
    }

    .menu {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    a {
        display: block;
        padding: 15px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        text-align: center;
        border-radius: 7px;
    }

    a:hover {
        background: #1e40af;
    }

    .clients {
        background: #0f766e;
    }

    .clients:hover {
        background: #115e59;
    }
</style>

</head>

<body>

<div class="container">

<h1>Application de facturation</h1>

<h2>Gestion des clients</h2>

<div class="menu">
    <a class="clients" href="client/ajoute_client.php">
        Ajouter un client
    </a>
</div>

<h2>Gestion des factures</h2>

<div class="menu">
    <a href="ajoute_facture.php">
        Ajouter une facture
    </a>

    <a href="affichage.php">
        Liste des factures
    </a>

    <a href="ajouter_articles_facture.php">
        Ajouter des articles
    </a>

    

</div>
</body>
</html>