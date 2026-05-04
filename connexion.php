<?php
require_once 'config/connexion.php';
session_start();

$erreur = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = htmlspecialchars(trim($_POST['username']));
    $motdepasse = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($motdepasse, $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: accueil.php");
        exit();
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
   <link rel="stylesheet" href="connexion.css">
</head>
<body>

   
    <form method="POST">
        <h2> Connexion</h2>
        
       <label for="username"> Username</label> <input type="text" name="username" placeholder="Nom d'utilisateur" required> <br>
       <label for="password">Password</label> <input type="password" name="password" placeholder="Mot de passe" required><br>
        <button type="submit">Se connecter</button>
    </form>

    <?php if ($erreur): ?>
       
        <p><?= $erreur ?></p>
    <?php endif; ?>

    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>

    

</body>
</html>