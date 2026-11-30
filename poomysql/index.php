<?php
try{
    $dsn="mysql:host=localhost;dbname=club";
    $db= new PDO($dsn, "root","2011");
$stm=$db->prepare("select * from Etudiant");
$stm->execute();
$tab_etd=$stm->fetchAll();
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
    <a href="ajouter.php">ajouter</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>nom</th>
            <th>prenom</th>
            <th>Action</th>
        </tr>
        <?php foreach($tab_etd as $etd) :?>
            <tr>
                <td><?= $etd[0] ?></td>
                <td><?= $etd[1] ?></td>
                <td><?= $etd[2] ?></td>
                <td><a href="supprimer.php?id=<?= $etd[0] ?>">supprimer</a> <a href="modifier.php?id=<?= $etd[0] ?>&nom=<?= $etd[1] ?>&prenom=<?= $etd[2] ?>">modifier</a></td>
            </tr>
            <?php endforeach;?>
    </table>
</body>
</html>