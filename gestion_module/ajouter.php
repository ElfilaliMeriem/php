<?php
include_once("operation.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>nouveau module</h1>
    <form action="ajouter.php" method="POST">
        <label>code de la module:</label><br>
        <input type="text" name="code_module"><br><br>
        <label>nom de la module:</label><br>
        <input type="text" name="nom_module"><br><br>
        <label>masse horaire:</label><br>
        <input type="text" name="masse_horaire"><br><br>
        <input type="submit" name="ajouter" value="Enregistrer">
    </form>
        <?php
    if(isset($_POST['ajouter'])){
    if (file_exists("data.txt")) {
        foreach($Modules as $m){
                $ligne=$m["code"].",".$m["nom"].",".$m["masse_horaire"]."\n";
                fwrite($f,$ligne);
        }
        $idFile = fopen("data.txt", "a");
        fwrite($idFile, $ligne);
    }
    fclose($idFile);
header('Location:index.php');
    }
    ?>
</body>
</html>