<?php
require_once("conexion.php");
$ref = $_GET["ref"];
$stm = $db->prepare("select * from Produit where Réf=:a");
$stm->execute([":a"=>$ref]);
$t=$stm->fetch();
if (isset($_POST["modifier"])){
    $nv_des = $_POST["designation"];
    $nv_cat = $_POST["categorie"];
    $nv_prix = $_POST["prix"];
    $nv_qtt = $_POST["quatite"];
    $nv_date = date("Y-m-d",strtotime($_POST["date"]));
    $stm = $db->prepare("update Produit set désignation=:a, catégorie=:b, prix=:c, quantité=:d, dateCréation=:e where Réf=:f");
    $stm->execute([
        ":a"=>$nv_des,
        ":b"=>$nv_cat,
        ":c"=>$nv_prix,
        ":d"=>$nv_qtt,
        ":e"=>$nv_date,
        ":f"=>$ref
    ]);
    header('location:listeProduits.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Modifier le produit de référence : <?= $ref ?></h2>
    <form action="modifierProduit.php?ref=<?= $ref ?>" method="post">
        <label for="des">Désignation</label>
        <input type="text" name="designation" id="des" value=<?= $t[1]?>><br><br>
        <label for="cat">Catégorie</label>
        <select name="categorie" id="cat">
            <option value=<?= $t[2] ?> selected><?= $t[2] ?></option>
            <option value="Electrique">Electrique</option>
            <option value="Nettoyage">Nettoyage</option>
            <option value="Cosmétique">Cosmétique</option>
        </select><br><br>
        <label for="prix">Prix</label>
        <input type="number" name="prix" id="prix" value=<?= $t[3] ?>><br><br>
        <label for="qtt">Quantité</label>
        <input type="number" name="quatite" id="qtt" value=<?= $t[4] ?>><br><br>
        <label for="date">Date de création</label>
        <input type="date" name="date" id="date" value=<?= $t[5] ?>><br><br>
        <input type="submit" value="mettre à jour" name="modifier">
    </form>
</body>
</html>