<?php

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit();
}
require_once 'config/connexion.php';

$erreur = "";
$succes = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $prix      = floatval($_POST['prix']);
    $categorie = htmlspecialchars(trim($_POST['categorie']));

    $designation = htmlspecialchars(trim($_POST['designation']));

if ($designation && $prix) {
    $stmt = $pdo->prepare("INSERT INTO article (designation, prix, categorie) VALUES (?, ?, ?)");
    $stmt->execute([$designation, $prix, $categorie]);
        $succes = "Article ajouté avec succès !";
    } else {
        $erreur = "Le désignation et le prix sont obligatoires.";
    }
}


$articles = $pdo->query("SELECT * FROM article ORDER BY designation ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles</title>
    <link rel="stylesheet" href="voirarticle.css">
</head>
<body>

    
    <h1>Liste des articles</h1>
    <a href="accueil.php">← Retour à l'accueil</a>

    <?php if ($erreur): ?>
        <p><?= $erreur ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <p><?= $succes ?></p>
    <?php endif; ?>


    
    <form method="POST">
        <!-- ✏️ Mise en forme libre -->
        <input type="text" name="designation" placeholder="Désignation de l'article" required>
        <input type="number" name="prix"      placeholder="Prix unitaire"   step="0.01" required>
        <input type="text"   name="categorie" placeholder="Catégorie">
        <button type="submit">Ajouter l'article</button>
    </form>


    
    <?php if (empty($articles)): ?>
        <p>Aucun article enregistré. Ajoutez un nouvel article ci-dessus.</p>

    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Désignation</th>
                    <th>Prix unitaire</th>
                    <th>Catégorie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?= $article['id_article'] ?></td>
                    <td><?= $article['designation'] ?></td>
                    <td><?= $article['prix'] ?> FCFA</td>
                    <td><?= $article['categorie'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>