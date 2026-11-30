<?php
try{
    $dsn="mysql:host=localhost;dbname=club";
    $db= new PDO($dsn, "root","2011");
    if (isset($_POST["ajouter"])){
        if (!empty($_POST["nom"]) and (!empty($_POST["prenom"]))){
            $nom = $_POST["nom"];
            $prenom = $_POST["prenom"];
    $stm=$db->prepare("INSERT INTO Etudiant(nom, prenom) VALUES(?,?)");
    $stm->execute([$nom,$prenom]);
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
    <h1>nouveau Etudiant</h1>
    <form action="ajouter.php" method="POST">
        <label>nom de la Etudiant:</label><br>
        <input type="text" name="nom"><br><br>
        <label>prenom de la Etudiant:</label><br>
        <input type="text" name="prenom"><br><br>
        <input type="submit" name="ajouter" value="Enregistrer">
    </form>

</body>
</html>