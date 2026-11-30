<?php
require_once("conexion.php");
$stm=$db->prepare("select * from Produit");
$stm->execute();
$tab_etd=$stm->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script>
        function confirmerSuppression(id){
            let a=confirm("voulez vous vraiment supprimer le produit de référence " + id + "?");
            return a;
        }
    </script>
</head>
<body>
    <a href="ajouterProduit.php">ajouter</a>
    <table border="1">
        <tr>
            <th>Réference</th>
            <th>designation</th>
            <th>Catégorie</th>
            <th>prix</th>
            <th>quatite</th>
            <th>Date de création</th>
            <th>Action</th>
        </tr>
        <?php foreach($tab_etd as $etd) :?>
            <tr>
                <td><?= $etd[0] ?></td>
                <td><?= $etd[1] ?></td>
                <td><?= $etd[2] ?></td>
                <td><?= $etd[3] ?></td>
                <td><?= $etd[4] ?></td>
                <td><?= $etd[5] ?></td>
                <td><a href="supprimerProduit.php?ref=<?= $etd[0] ?>" onclick = "return confirmerSuppression(<?= $etd[0] ?>)" >supprimer</a> <a href="modifierProduit.php?ref=<?= $etd[0] ?>">modifier</a></td>
            </tr>
            <?php endforeach;?>
    </table>
</body>
</html>