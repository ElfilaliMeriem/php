<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php $groupe=["DEV1"=>["meriem"=>20,"hajar"=>18, "abde"=>18, "meh"=>17, "salma"=>16, "wijdane"=>20], "DEV2"=>["meriem"=>20,"hajar"=>18, "abde"=>18, "meh"=>17, "salma"=>16], "DEV3"=>["meriem"=>20,"hajar"=>18, "abde"=>18, "meh"=>17, "salma"=>16], "DEV4"=>["meriem"=>20,"hajar"=>18, "abde"=>18, "meh"=>17, "salma"=>16]];?>
    <table border="1">
        <tr>
            <th>Groupes</th>
            <th colspan="6">Etudiant</th>
        </tr>
        <?php foreach($groupe as $x => $y):?>
        <tr>
            <td rowspan="2"><?=$x?></td>
        
            <?php foreach ($y as $key => $val):?>
                <td><?=$key?></td>
            <?php endforeach;?>
        </tr>
        <tr>
            <?php foreach ($y as $val):?>
                <td><?=$val?></td>
            <?php endforeach;?>
        </tr>
        <?php endforeach;?>
    </table>
    
</body>
</html>