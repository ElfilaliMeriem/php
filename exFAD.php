<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $services=["Informatique","logistique","achats"];
    $personnels=[["nom"=>"kehlaoui","service"=>"Informatique"],["nom"=>"saad","service"=>"achats"],
    ["nom"=>"ayman","service"=>"logistique"],["nom"=>"mostafa","service"=>"Informatique"],
    ["nom"=>"hamza","service"=>"Informatique"],["nom"=>"nour","service"=>"achats"],
    ["nom"=>"man3rf","service"=>"logistique"],["nom"=>"chi wa7ed","service"=>"achats"],
    ["nom"=>"chi we7da","service"=>"Informatique"],["nom"=>"wa7ed nass","service"=>"logistiques"],
    ["nom"=>"mohammed","service"=>"achats"]]
    ?>
    <form method="post">
        <select name="services">
                <?php foreach($services as $val):?>
                <option value=<?= $val ?>><?= $val ?></option>
                <?php endforeach;?>
        </select>
        <br><br><br>
        <input type="submit" value="valide">
    </form>
    <br><hr>
    
    <?php if (!empty($_POST["services"])):?>
        <?php $service = $_POST["services"];
    
    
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
    <select name="" id="">
        <?php foreach ($nom as $k => $v):?>
        <option value=<?= $v?> ><?= $v ?></option>
        <?php endforeach;?>
    </select>
    <?php endif;?>
</body>
</html>