<?php

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
   <link rel="stylesheet" href="accueil.css">
</head>
<body>


    <header>
        <div class="logo-gauche">
        
            <img src="logoeneam.png" alt="Logo gauche">
        </div>

        <div class="titre">
            <h1>BIENVENU SUR MA PLATEFORME</h1>
        </div>

        <div class="logo-droit">
            
            <img src="logouac.png" alt="Logo droit">
        </div>
    </header>
<hr>

    <main>



        <h2><a href="voirarticles.php">Articles</a></h2>
        <h2><a href="listeventes.php">Ventes</a></h2>
        <h2><a href="formulairevente.php">Effectuer une vente</a></h2>
        <h2><a href="listeclient.php">Liste clients</a></h2>

    
        <a href="deconnexion.php">Se déconnecter</a>

    </main>

</body>
</html>