<?php
require_once("conexion.php");

$stm=$db->prepare("select * from stagiaire");
$stm->execute();
$tab=$stm->fetchAll();



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Photo</th>
            <th>code</th>
            <th>Nom_stagiaire</th>
            <th>Note</th>
            <th>Action</th>
        </tr>
        <?php foreach($tab as $t):?>
        <tr>
            <td><img src="<?= $t[3] ?>" width="50" ></td>
            <td><?= $t[0] ?></td>
            <td><?= $t[1] ?></td>
            <td><?= $t[2] ?></td>
            <td><a href="supp.php?ref=<?= $t[0] ?>">supprimer</a></td>
        </tr>
        <?php endforeach;?>
    </table>
</body>
</html>