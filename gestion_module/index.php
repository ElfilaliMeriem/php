<?php
include_once("operation.php");
lecture();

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
            <th>code_module</th>
            <th>nom_module</th>
            <th>masse horaire</th>
        </tr>
        <?php foreach($Modules as $mdl):?>
        <tr>
            <td><?=$mdl["code"]?></td>
            <td><?=$mdl["nom"]?></td>
            <td><?=$mdl["masse_horaire"]?></td>
        </tr>
        <?php endforeach;?>
    </table>
</body>
</html>