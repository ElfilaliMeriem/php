<?php
 
$personnels=[];

function Enregistrer(){
    global $personnels;
    if (file_exists("data.txt")) {
        $idFile = fopen("data.txt", "w");
        foreach($personnels as $p){
            $id=$p['id'];
            $nom=$p['nom'];
            $fonction=$p['fonction'];
            $ligne="$id,$nom,$fonction\n";
            fwrite($idFile, $ligne);
        }
       
        fclose($idFile);
}
}
 
if(file_exists("data.txt")) {
    $idFile = fopen("data.txt", "r");

    while(!feof($idFile)){
        $ligne= fgets($idFile);
        $ligne = trim($ligne);

        if($ligne == "") {
            continue;
        }
        $donnees = explode(",", $ligne);
        $p['id'] = $donnees[0];
        $p['nom'] = $donnees[1];
        $p['fonction'] = $donnees[2];
        array_push($personnels,$p);
    }

    fclose($idFile);
}

if(isset($_GET['action']) && $_GET['action']="delete" ){
    $id=$_GET['id'];
    for($i=0;$i<count($personnels);$i++)
    {
        if($personnels[$i]['id']==$id){
            array_splice($personnels,$i,1);
            break;
        }
    }
    Enregistrer();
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
<a href="ajouter.php">nouveau personnel</a>
<h1>liste des personnels</h1>
<table border="2">
    <tr><th>ID</th>
<th>Nom</th>
<th>fonction</th>
<th>Action</th></tr>
<?php foreach($personnels as $p):?>
<tr>
    <td><?=$p['id']?></td>
     <td><?=$p['nom']?></td>
      <td><?=$p['fonction']?></td>
      <td><a href="affichage.php?action=delete&id=<?=$p['id']?>">supprimer</a> <a href="ajouter.php?action=update&id=<?=$p['id']?>">modifier</a></td>
</tr>
<?php endforeach;?>
</table>
   
</body>
</html>