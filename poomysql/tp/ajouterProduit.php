<?php
require_once("conexion.php");
if (isset($_POST["ajouter"])){
    $des=$_POST["designation"];
    $cat=$_POST["categorie"];
    $prix=$_POST["prix"];
    $qtt=$_POST["quatite"];
    $date=date("Y-m-d",strtotime($_POST["date"]));
    $stm=$db->prepare("insert into Produit(désignation,catégorie,prix,quantité,dateCréation) values(?,?,?,?,?)");
    $stm->execute([$des,$cat,$prix,$qtt,$date]);
    header('Location:listeProduits.php');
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
    <h2>Ajouter un produit:</h2>
    <form action="ajouterProduit.php" method="post">
        <label for="des">Désignation</label>
        <input type="text" name="designation" id="des"><br><br>
        <label for="cat">Catégorie</label>
        <select name="categorie" id="cat" >
            <option value="Electrique">Electrique</option>
            <option value="Nettoyage" >Nettoyage</option>
            <option value="Cosmétique" >Cosmétique</option>
        </select><br><br>
        <label for="prix">Prix</label>
        <input type="number" name="prix" id="prix"><br><br>
        <label for="qtt">Quantité</label>
        <input type="number" name="quatite" id="qtt"><br><br>
        <label for="date">Date de création</label>
        <input type="date" name="date" id="date"><br><br>
        <input type="submit" value="Ajouter un produite" name="ajouter">
        <input type="reset" value="Réinitialiser" name="reinitialiser">
    </form>
</body>
</html>