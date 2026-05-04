<?php
require_once 'config/connexion.php';
session_start();

$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $username = htmlspecialchars(trim($_POST['username']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->fetch()) {
        $erreur = "Ce nom d'utilisateur existe déjà.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $password]);
        $succes = "Compte créé ! <a href='connexion.php'>Se connecter</a>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="inscription.css">
</head>
<body>

    
    <form method="POST">
        
       <label for="username">User</label> <input type="text" name="username" placeholder="Nom d'utilisateur" required>
       <label for="password">password</label> <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">S'inscrire</button>
    </form>

    <?php if ($erreur): ?>
        
        <p><?= $erreur ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        
        <p><?= $succes ?></p>
    <?php endif; ?>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>

</body>
</html>