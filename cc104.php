<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!-- ex1 -->
    <?php function nombrePaire($n){
        $str=strval($n);
        $cont=0;
        for ($i=0; $i<strlen($str) ; $i++){
            $num = + $str[$i];
            if ($num % 2 == 0){
                $cont += 1;
            }
        }
        return $cont;
    }
    echo nombrePaire(807214);
    ?>
    <br>
    <!-- ex2 -->
    <?php 
    $module=["DD"=>"Developpement digital",
    "ID"=>"Infrastructure digital",
    "DWFS"=>"Developpement web full stack"]
    ?>
    <table border="1">
        <tr>
            <th>Code</th>
            <th>Intitulé Module</th>
        </tr>
        <?php foreach ($module as $key => $val):?>
        <tr>
            <td><?= $key ?></td>
            <td><?= $val ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php 
    foreach ($module as &$val){
        $mot = explode(" ",$val);
        foreach ($mot as &$str){
            if ($str === "digital"){
                $str = "informatique";
            }
        }
        $val = implode(" ",$mot);
        
    }
    ?>
    
    <br><hr>
    
    <br><hr>
    <?php foreach ($module as $k => $v){
        echo $v."<br>";
    }?>
    <!-- ex3 -->
    <br><hr><br><hr>
    <?php 
    $sports=["Course a pied","Football","Natation","Tennis","Cyclisme"]
    ?>
    <h3>Demande d'adhésion</h3>
    <form action="" method="get">
        Nom <br><input type="text" name="nom" size="30"><br>
        Télephone <br><input type="tel" name="tel" size="30">
        <br>Sports pratiqués: <br>
        <select name="sport[]" multiple size="5">
            <?php foreach ($sports as $v):?>
            <option value=<?= $v?>><?= $v?></option>
            <?php endforeach;?>
        </select><br>
        <input type="submit" value="Valider" name="valider">
    </form><br>
    <hr>
    <?php
    function dateajourd(){
        echo date("d/m/y",strtotime("+9 months"));
    }
    ?>
    <?php
    if (isset($_GET["valider"])){
        $n=$_GET["nom"];
        $t=$_GET["tel"];
        $sport=$_GET["sport"];
        $i=1;
        if (!empty(trim($n)) && strlen($t)===10){
            echo "<h2>Recapitulatif de l'inscription</h2><br>";
            echo "Nom: $n <br>Telephone: $t <br> Date d'expiration de l'adhesion: ";
            dateajourd();
            echo "<br>";
            echo "Sports pratiques:";
            echo "<table border='1'>";
            foreach ($sport as $s){
                echo "<tr>";
                    echo "<td> $i </td>";
                    echo "<td> $s </td>";
                echo "</tr>";
                $i++;
            }
            echo "</table>";
            echo "NB:L'adhesion s'expire apres neuf mois";

        }elseif (empty(trim($n))){
            echo "Erreur , Le champs Nom est vide";
        }else{
            echo "Erreur, le numero de telephone differe de 10";
        }

    }
    ?>

</body>
</html>