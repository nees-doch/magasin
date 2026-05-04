<?php
// Immuable
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit();
}
require_once 'config/connexion.php';

$erreur = "";
$succes = "";


$clients  = $pdo->query("SELECT id_client, nom, prenom FROM client ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
$articles = $pdo->query("SELECT id_article, designation, prix FROM article ORDER BY designation ASC")->fetchAll(PDO::FETCH_ASSOC);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_client  = intval($_POST['id_client']);
    $id_article = intval($_POST['id_article']);
    $quantite   = intval($_POST['quantite']);
    $date       = $_POST['date'];

    
    $stmt = $pdo->prepare("SELECT prix FROM article WHERE id_article = ?");
    $stmt->execute([$id_article]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    $prix_unit = $article['prix'];

    if ($id_client && $id_article && $quantite > 0 && $date) {
        
        $stmt = $pdo->prepare("INSERT INTO commande (id_client, date) VALUES (?, ?)");
        $stmt->execute([$id_client, $date]);
        $id_comm = $pdo->lastInsertId();

        
        $stmt = $pdo->prepare("INSERT INTO ligne (id_comm, id_article, quantite, prix_unit) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_comm, $id_article, $quantite, $prix_unit]);

        $succes = "Vente enregistrée avec succès !";
    } else {
        $erreur = "Tous les champs sont obligatoires et la quantité doit être supérieure à 0.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Effectuer une vente</title>
    <link rel="stylesheet" href="formulairevente.css">
</head>
<body>

    
    <h1>Effectuer une vente</h1>
    <a href="accueil.php">← Retour à l'accueil</a>

    <?php if ($erreur): ?>
       
        <p><?= $erreur ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
     
        <p><?= $succes ?></p>
    <?php endif; ?>


    
    <?php if (empty($clients)): ?>
        <p>
            Aucun client enregistré.
            <a href="listeclient.php">Ajouter un client d'abord</a>
        </p>

    <?php elseif (empty($articles)): ?>
        <p>
            Aucun article enregistré.
            <a href="voirarticles.php">Ajouter un article d'abord</a>
        </p>

    <?php else: ?>

        
        <form method="POST">

           
            <label for="id_client">Client</label>
            <select name="id_client" id="id_client" required>
                <option value="">-- Choisir un client --</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= $client['id_client'] ?>">
                        <?= $client['nom'] . ' ' . $client['prenom'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            
            <label for="id_article">Article</label>
            <select name="id_article" id="id_article" required>
                <option value="">-- Choisir un article --</option>
                <?php foreach ($articles as $article): ?>
                    <option value="<?= $article['id_article'] ?>">
                       <?= $article['designation'] . ' — ' . $article['prix'] . ' FCFA' ?>
                    </option>
                <?php endforeach; ?>
            </select>

            
            <label for="quantite">Quantité</label>
            <input type="number" name="quantite" id="quantite"
                   min="1" placeholder="Quantité" required>

           
            <label for="date">Date de la vente</label>
            <input type="date" name="date" id="date" required>

            
            <button type="submit">Enregistrer la vente</button>

        </form>

    <?php endif; ?>

</body>
</html>