<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset>
        <form action="" method="post">
        <legend>Chercher des ordinateurs</legend>
        Prix maximal <input type="number" name="rechprix" > Dhs <br>
        <input type="submit" value="Ok" name="rech">
        </form>
    </fieldset>
    <?php
    if (isset($_POST["rech"])):?>
    <?php
    $prix = $_POST["rechprix"];
    require_once("conexion.php");
    $stm = $db->prepare("select * from ordinateur where prix < :a");
    $stm->execute([":a"=>$prix]);
    $tab = $stm->fetchAll();
    ?>
    <table border="1">
        <tr>
            <th>Code</th>
            <th>Marque</th>
            <th>Prix (Dhs)</th>
        </tr>
        <?php foreach($tab as $t) :?>
        <tr>
            <td><?= $t[0] ?></td>
            <td><?= $t[1] ?></td>
            <td><?= $t[2] ?></td>
        </tr>
        <?php endforeach;?>
    </table>
    <?php endif;?>
</body>
</html>