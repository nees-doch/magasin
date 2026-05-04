<?php

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit();
}
require_once 'config/connexion.php';


$ventes = $pdo->query("
    SELECT
        commande.id_comm,
        commande.date,
        client.nom,
        client.prenom,
        client.ville,
        article.designation,
        article.categorie,
        ligne.quantite,
        ligne.prix_unit,
        (ligne.quantite * ligne.prix_unit) AS total
    FROM commande
    JOIN client  ON commande.id_client  = client.id_client
    JOIN ligne   ON commande.id_comm    = ligne.id_comm
    JOIN article ON ligne.id_article    = article.id_article
    ORDER BY commande.date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des ventes</title>
    <link rel="stylesheet" href="listeventes.css">
</head>
<body>

    
    <h1>Liste des ventes</h1>
    <a href="accueil.php">← Retour à l'accueil</a>
    <a href="formulairevente.php">+ Nouvelle vente</a>


    
    <?php if (empty($ventes)): ?>
        <p>
            Aucune vente enregistrée.
            <a href="formulairevente.php">Effectuer une vente</a>
        </p>

    <?php else: ?>
        <table>
            <thead>
                <tr>
                    
                    <th>N° Commande</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Ville</th>
                    <th>Article</th>
                    <th>Catégorie</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventes as $vente): ?>
                <tr>
                    
                    <td><?= $vente['id_comm'] ?></td>
                    <td><?= $vente['date'] ?></td>
                    <td><?= $vente['nom'] . ' ' . $vente['prenom'] ?></td>
                    <td><?= $vente['ville'] ?></td>
                    <td><?= $vente['designation'] ?></td>
                    <td><?= $vente['categorie'] ?></td>
                    <td><?= $vente['quantite'] ?></td>
                    <td><?= $vente['prix_unit'] ?> FCFA</td>
                    <td><?= $vente['total'] ?> FCFA</td>
                </tr>
                <?php endforeach; ?>
            </tbody>

            
            <tfoot>
                <tr>
                    <td colspan="8">Total général</td>
                    <td>
                        <?php
                        $total_general = array_sum(array_column($ventes, 'total'));
                        echo $total_general . ' FCFA';
                        ?>
                    </td>
                </tr>
            </tfoot>

        </table>
    <?php endif; ?>

</body>
</html>