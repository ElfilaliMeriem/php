<?php
require_once("conexion.php");
if (isset($_POST["ajouter"])){
    $mar=$_POST["mar"];
    $prix = $_POST["prix"];
    $stm = $db->prepare("insert into ordinateur(marque, prix) values(?,?)");
    $stm->execute([$mar,$prix]);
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
    <h2>Nouvel Ordinateur</h2>
    <form action="ajouterOrdinateur.php" method="post">
        Marque <input type="text" name="mar" ><br><br>
        Prix <input type="number" name="prix"><br><br>
        <input type="submit" value="Ajouter" name="ajouter"> <input type="reset" value="Vider les champs">
    </form>
</body>
</html>