<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $modules = ["DD"=>"Dévelopment digital", "ID"=>"Infrastructure digital", "DWFS"=>"Dévelopment Web full stack"]; 
    ?>
    <table border="1">
        <thead>
            <tr>
                <th>Code</th>
                <th>Nom</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <?php foreach($modules as $module=>$nom):?>
                <td><?= $module ?></td>
                <td><?= $nom ?></td>

            </tr>

        </tbody>
        <?php endforeach?>
    </table>
    
</body>
</html>