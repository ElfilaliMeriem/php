<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table > td {
            border: 1px solide black
        }
    </style>
</head>
<body>
    <?php
    $h=null;
    if(empty($h)) echo "vide"."<br>";
    else echo "non vide"."<br>";
    ?>
    <h2>Exercice1</h2>
    <?php
    $a = "Bonjour";
    $b = 25;
    $c = 12.5;
    $d = true;
    $e = array(1,2,3);
    echo gettype($a)."<br>";
    echo gettype($b)."<br>";
    echo gettype($c)."<br>";
    echo gettype($d)."<br>";
    echo gettype($e)."<br>";
    ?>
    <h2>Exercice2</h2>
    <?php
    $nom = "Meriem";
    $filiere = "Dev";
    ?>
    <p><?=$nom?>; <br>
    <?=$filiere?>;</p>
    <h2>Exercice3</h2>
    <?php 
    $ecole = "ISTAG";
    $ville = "Mekens";
    echo "je suis Etudiant a ".$ecole." a ".$ville;
    ?>
    <h2>Exercice4</h2>
    <?php 
    $x = 10;
    $y = 10.5;
    $z = "PHP";
    echo gettype($x)."<br>";
    echo gettype($y)."<br>";
    echo gettype($z)."<br>";
    ?>
    <h2>Exercice5</h2>
    <?php 
    $x = 10;
    $y = "Meriem";
    echo var_dump($x)."<br>";
    echo var_dump($y)."<br>";
    ?>
    <h2>Exercice6</h2>
    <?php 
    $a = 5.7;
    echo gettype($a)."<br>";
    echo settype($a, "int")."<br>";
    echo gettype($a)."<br>";
    ?>
    <h2>Exercice7</h2>
    <?php
    $x = 10;
    //isset()
    if (isset($x)) echo "true"."<br>";
    else echo "false"."<br>";
    //empty()
    if(empty($x)) echo "vide"."<br>";
    else echo "non vide"."<br>";
    //unset()
    unset($x);
    //isset()
    if (isset($x)) echo "true"."<br>";
    else echo "false"."<br>";
    ?>
    <h2>Exercice8</h2>
    <?php 
    $a = 20;
    $b = 4;
    echo "Somme: ".$a + $b."<br>";
    echo "Difference: ".$a - $b."<br>";
    echo "Produit: ".$a * $b."<br>";
    echo "Division: ".$a / $b."<br>";
    ?>
    <h2>Exercice9</h2>
    <?php
    $a = 10;
    $b = 10.5;
    if ($a > $b) echo $a." est superieur a ".$b;
    else if ($a = $b) echo $a." est egal a ".$b;
    else echo $b." est superieur a ".$a
    ?>
    <h2>Exercice10</h2>
    <?php
    $age = 22;
    if ($age >= 18) echo "Majeur";
    else echo "Mineur";
    ?>
    <h2>Exercice11</h2>
    <?php
    $note = 20;
    if ($note >= 10) echo "Admis";
    else echo "Ajourne";
    ?>
    <h2>Exercice12</h2>
    <?php
    $note = 16;
    if($note >= 16) echo "Tres bien";
    else if ($note >= 14) echo "Bien";
    else if ($note >= 12) echo "Assez Bien";
    else if ($note >= 10) echo "Passable";
    else echo "Ajourne"
    ?>
    <h2>Exercice13</h2>
    <?php
    for ($i=1; $i<=10; $i++):?>
    <p>Bonjour</p>
    <?php endfor;?>
    <h2>Exercice14</h2>
    <?php
    for ($i=1; $i<=20; $i++):?>
    <p><?=$i?></p>
    <?php endfor;?>
    <h2>Exercice15</h2>
    <!-- v1 -->
    <table border="1" cellspacing="0" cellpadding="10">
    <?php
    $n=5;
    for ($i=1; $i<=10; $i++):?>
        <tr>
            <td><?=$n?>*<?=$i?></td>
            <td><?=$n*$i?></td>
        </tr>
    <?php endfor;?>
    </table>
    <!-- v2 -->
    <br><br>
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <td cellpadding="10"></td>
    <?php
    $n=5;
    for ($j=1; $j<=$n; $j++):?>
            <td><?=$j?></td>
    <?php endfor;?>
        </tr>
    <?php
    for ($i=1; $i<=$n; $i++):?>
            <tr>
                <td><?=$i?></td>
                <?php
                for ($x=1; $x<=$n; $x++):?>
                    <?php
                    if ($x == $i):?>
                    <td style="background-color:yellow"><?=$x*$i?></td>
                    <?php 
                    else :?>
                    <td><?=$x*$i?></td> 
                    <?php endif;?>
                <?php endfor;?>
            </tr>
    <?php endfor;?>
    
    </table>
    <br><br>
    
    
</body>
</html>