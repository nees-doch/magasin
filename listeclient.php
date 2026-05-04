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
    $nom     = htmlspecialchars(trim($_POST['nom']));
    $prenom  = htmlspecialchars(trim($_POST['prenom']));
    $age     = intval($_POST['age']);
    $adresse = htmlspecialchars(trim($_POST['adresse']));
    $ville   = htmlspecialchars(trim($_POST['ville']));
    $mail    = htmlspecialchars(trim($_POST['mail']));

    if ($nom && $prenom) {
        $stmt = $pdo->prepare("INSERT INTO client (nom, prenom, age, adresse, ville, mail) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $age, $adresse, $ville, $mail]);
        $succes = "Client ajouté avec succès !";
    } else {
        $erreur = "Le nom et le prénom sont obligatoires.";
    }
}


$clients = $pdo->query("SELECT * FROM client ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des clients</title>
   <link rel="stylesheet" href="listeclient.css">
</head>
<body>


    <h1>Liste des clients</h1>
    <a href="accueil.php">← Retour à l'accueil</a>

    <?php if ($erreur): ?>
    
        <p><?= $erreur ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
    
        <p><?= $succes ?></p>
    <?php endif; ?>


    
    <form method="POST">
        
        <input type="text"   name="nom"     placeholder="Nom"      required>
        <input type="text"   name="prenom"  placeholder="Prénom"   required>
        <input type="number" name="age"     placeholder="Âge">
        <input type="text"   name="adresse" placeholder="Adresse">
        <input type="text"   name="ville"   placeholder="Ville">
        <input type="email"  name="mail"    placeholder="Email">
        <button type="submit">Ajouter le client</button>
    </form>



    <?php if (empty($clients)): ?>
    
        <p>Aucun client enregistré. Ajoutez un nouveau client ci-dessus.</p>

    <?php else: ?>
        <table>
            <thead>
                <tr>
                    
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Âge</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                <tr>
                    <!-- Immuable -->
                    <td><?= $client['id_client'] ?></td>
                    <td><?= $client['nom'] ?></td>
                    <td><?= $client['prenom'] ?></td>
                    <td><?= $client['age'] ?></td>
                    <td><?= $client['adresse'] ?></td>
                    <td><?= $client['ville'] ?></td>
                    <td><?= $client['mail'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>