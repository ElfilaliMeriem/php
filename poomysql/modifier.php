<?php

try{
    $dsn="mysql:host=localhost;dbname=club";
    $db= new PDO($dsn, "root","2011");
    $id=$_GET['id'];
    $nom=$_GET['nom'];
    $prenom=$_GET['prenom'];
    if (isset($_POST["modufier"])){
        if (!empty($_POST["nom"]) and (!empty($_POST["prenom"]))){
            $nv_nom = $_POST["nom"];
            $nv_prenom = $_POST["prenom"];
    $stm=$db->prepare("update Etudiant set nom = '$nv_nom', prenom = '$nv_prenom' where id_etudiant = $id");
    $stm->execute();
        }
        header('Location:index.php');
    }
    
}catch(PDOException $e){
    echo "erreur".$e->getMessage();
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
    <h1>Modifier Etudiant</h1>
    <form action="modifier.php?id=<?= $id ?>" method="POST">
        <label>nom de la Etudiant:</label><br>
        <input type="text" name="nom" value="<?= $nom ?>"><br><br>
        <label>prenom de la Etudiant:</label><br>
        <input type="text" name="prenom" value="<?= $prenom ?>"><br><br>
        <input type="submit" name="modufier" value="Enregistrer">
    </form>
</body>
</html>