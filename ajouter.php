<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>nouveau personnel</h1>
 
<form action="ajouter.php" method="POST">
        <label>ID:</label><br>
        <input type="text" name="id"><br><br>
 
        <label>Nom:</label><br>
        <input type="text" name="nom"><br><br>
 
        <label>Poste:</label><br>
        <input type="text" name="poste"><br><br>
 
        <input type="submit" name="ajouter" value="Enregistrer">
    </form>
 
    <?php
    if(isset($_POST['ajouter'])){
 
    $id=$_POST['id'];
     $nom=$_POST['nom'];
      $fonction=$_POST['poste'];
      $ligne="\n$id,$nom,$fonction";
      if (file_exists("data.txt")) {
        $idFile = fopen("data.txt", "a");
        fwrite($idFile, $ligne);
        fclose($idFile);
}
echo "personnel ajouté";
header('Location:affichage.php');
 
    }
 
    ?>
 
</body>
</html>