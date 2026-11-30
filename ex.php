<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php $tab = ["Meriem"=>22, "hajar"=>19, "meh"=>19,];
    echo $tab["hajar"]. "<br>";
    $tab["abde"]=26;
    echo $tab["abde"]."<br>";
    foreach ($tab as $val){
        echo $val ."<br>";
    }
    foreach ($tab as $key => $val){
        echo $key ."<br>";
        echo $val ."<br>";
    }
    ?>
    <br><hr>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nom</th>
            <th>Age</th>
        </tr>
        <?php foreach ($tab as $key => $val):?>
        <tr>
            <td><?=$key?></td>
            <td><?=$val?></td>
        </tr>
        <?php endforeach;?>
    </table>
</body>
</html>