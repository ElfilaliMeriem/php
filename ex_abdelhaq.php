<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    $employes = [
        "E01"=>["nom"=>"abdelhaq", "salaire"=>6000000000000000000000000000, "prime"=>10000],
        "E02"=>["nom"=>"meriem", "salaire"=>90000, "prime"=>500],
        "E03"=>["nom"=>"bint abdelhaq", "salaire"=>300000000000, "prime"=>2000]
    ];
    ?>
    <ul>
        <?php foreach ($employes as $key=>$val):?>
        <li><?= $key.": " .$val["nom"] ." (Salaire:".$val["salaire"].", Prime:".$val["prime"].")" ?></li>
        <?php endforeach ;?>
    </ul>
    <table border="1">
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Salaire</th>
                <th>Prime</th>
            </tr>
            
            <?php foreach($employes as $key => $val):?>
            <tr>
                <td><?= $key ?></td>
                <td><?= $val["nom"]?></td>
                <td><?= $val["salaire"]?></td>
                <td><?= $val["prime"]?></td>
            </tr>
            <?php endforeach?>
            
        </table>

        <table border="1">
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Total</th>
            </tr>
            <br>
            <?php foreach($employes as $key => $val):?>
                <?php $val["salaire_total"]=$val["salaire"]+$val["prime"]?>
                <tr>
                    <td><?= $key ?></td>
                    <td><?= $val["nom"]?></td>
                    <td><?= $val["salaire"]?></td>
                    <td><?= $val["prime"]?></td>
                    <td><?= $val["salaire_total"]?></td>
                </tr>
                <?php endforeach?>
                
            </table>
            <br>
        <table border="1">
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Total</th>
            </tr>
            
            <?php foreach($employes as $key => $val):?>
            <?php $val["salaire_total"]=$val["salaire"]+$val["prime"]?>
            <tr style="background-color:<?=($val["salaire_total"]<380000)?"red":"green"?>">
                <td><?= $key ?></td>
                <td><?= $val["nom"]?></td>
                <td><?= $val["salaire"]?></td>
                <td><?= $val["prime"]?></td>
                <td><?= $val["salaire_total"]?></td>
            </tr>
            <?php endforeach?>
            
        </table>
        <br>
        <?php foreach($employes as $key => $val):?>
        <?php if($val["salaire"]>320000):?>
        <p><?= $val["nom"]." gagne plus que 230000 dh"?></p>
        <?php endif?>
        <?php endforeach?>
        <table border="1">
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Total</th>
            </tr>
            
            <?php foreach($employes as $key => $val):?>
            <?php $val["salaire_total"]=$val["salaire"]+$val["prime"]?>
            <?php if($val["salaire_total"]>420000):?>
            <tr>
                <td><?= $key ?></td>
                <td><?= $val["nom"]?></td>
                <td><?= $val["salaire"]?></td>
                <td><?= $val["prime"]?></td>
                <td><?= $val["salaire_total"]?></td>
            </tr>
            <?php endif?>
            <?php endforeach?>
            
        </table>
        <br>
        <table border="1">
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Total</th>
                <th>Statut</th>
            </tr>
            
            <?php $n=1;
            $sa_tot=0;
            foreach($employes as $key => $val):?>
            <?php $val["salaire_total"]=$val["salaire"]+$val["prime"]?>
            <tr style="background-color:<?=($n%2==0)?"#f0e00a":"#e09e0e"?>">
                <td><?= $key ?></td>
                <td><?= $val["nom"]?></td>
                <td><?= $val["salaire"]?></td>
                <td><?= $val["prime"]?></td>
                <td><?= $val["salaire_total"]?></td>
                <td><?= ($val["prime"]>=700)?"Bon employé":"Standard"?></td>
            </tr>
            <?php $n+=1;
            $sa_tot+=$val["salaire"]?>
            <?php endforeach?>
            <?php $moy_sal=$sa_tot/count($employes) ?>
        </table>
        
        <p>Nombre total d'employés: <?= $n ?></p>
        <p>Masse salariale totale: <?= $sa_tot ?></p>
        <p>Moyenne des salaires:<?= $moy_sal ?></p>
        <br><br><br><br><br><br><br><br><br>




        <?php 
        function premier($nomber){
            $n=strval($nomber);
            $num=0;
            for ($i=0; $i < strlen($n); $i++){
                $test=TRUE;
                $b = intval($n[$i]);
                if($b==1 || $b==0){
                    $test=FALSE;
                }
                for ($j=2; $j < $b; $j++){
                    if ($b % $j == 0){
                        $test=FALSE;
                        break;
                    }
                }
                if ($test){
                    $num += 1;
                }
            }
            return $num;
        }
        echo premier(9999345143);
        ?>



        <br>
        <?php $a = 5 or FALSE;
        echo $a;
        echo "<br>";
        $c ="gfjk";
        $b ="2446";
        $b ??= $c;
        echo $b;
        echo "<br>";
        echo gettype(137.987);
        echo "<br>";
        echo gettype(137);
        echo "<br>";
        echo gettype(TRUE);
        echo "<br>";
        echo gettype(TRUE);
        echo "<br>";
        echo gettype("erfzcz");
        echo "<br>";
        echo gettype([1,2,3,5]);
        echo "<br>";
        echo gettype([1=>"a",2=>"b",3=>"c",5=>"e"]);
        echo "<br>";
        echo $a+$b;
        echo "<br>";
        print($a+$b);
        echo "<br>";
        $age = 6;
        echo settype($var,"type");
        
        ?>
</body>
</html>