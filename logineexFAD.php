<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $personnels=[["nom"=>"kehlaoui","service"=>"Informatique"],["nom"=>"saad","service"=>"achats"],
    ["nom"=>"ayman","service"=>"logistique"],["nom"=>"mostafa","service"=>"Informatique"],
    ["nom"=>"hamza","service"=>"Informatique"],["nom"=>"nour","service"=>"achats"],
    ["nom"=>"man3rf","service"=>"logistique"],["nom"=>"chi wa7ed","service"=>"achats"],
    ["nom"=>"chi we7da","service"=>"Informatique"],["nom"=>"wa7ed nass","service"=>"logistiques"],
    ["nom"=>"mohammed","service"=>"achats"]]
    ?>
    <?php if (!empty($_POST["services"])){
        $service = $_POST["services"];
    };
    echo $service."<br><br>";
    $nom=[];
    $cont=1;
    for ($i=0; $i<count($personnels); $i++){
        foreach($personnels[$i] as $key => $val){
            if ($val === $service){
                $nom[$cont] = $personnels[$i]["nom"];
                $cont++;
            }
        }
    }  
    ?>
    <table border="1">
        <tr>
            <th>Id</th>
            <th>Nom</th>
        </tr>
        <?php foreach ($nom as $k => $v):?>
        <tr>
            <td><?= $k ?></td>
            <td><?= $v ?></td>
        </tr>
        <?php endforeach;?>
    </table>
    

</body>
</html>