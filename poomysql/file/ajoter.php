<?php
require_once("conexion.php");
if (isset($_POST["ajouter"])){
    $nom1=$_POST["nom"];
    $note = $_POST["note"];
    if (isset($_FILES['file']))
    {
    $nom = "ficher/" . $_FILES["file"]["name"];
    $result = move_uploaded_file($_FILES["file"]["tmp_name"], $nom);
    }
    $stm = $db->prepare("insert into stagiaire(nom, note, img) values(?,?,?)");
    $stm->execute([$nom1,$note,$nom]);
    header('Location:index.php');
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
    <h2>Nouvel stagiaire</h2>
    <form action="ajoter.php" method="post" enctype="multipart/form-data">
        Nom <input type="text" name="nom" ><br><br>
        Note <input type="number" name="note"><br><br>
        Photo <input type="file" name="file"><br><br>
        <input type="submit" value="Ajouter" name="ajouter"> <input type="reset" value="Vider les champs">
    </form>
</body>
</html>