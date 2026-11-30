<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $a = 1;
    $b = 2;

    function somme()
    {
        global $a, $b;
        $a += 3;
        $b += 5;
    }

    somme();
    echo "a= $a <br> b= $b";
    ?>
    <br> <hr>
    <?php
    $tva = 20;

    function calculMontant()
    {
        $nbrArgs = func_num_args();
        $somme = 0;

        for ($i = 0; $i < $nbrArgs; $i++) {
            $somme += func_get_arg($i);
        }

        $tva = 10;
        return $somme + $somme * $tva / 100;
    }

    $prixA = 100;
    $prixB = 240;
    $prixC = 130;

    echo "Total à payer = " . calculMontant($prixA, $prixB, $prixC);
    ?>
    <br><hr>
    <?php
    function somme2()
    {
        static $c;
        $c++;
        return $c;
    }

    echo somme2(); // 1
    echo somme2(); // 2
    echo somme2(); // 3
    ?>
    <br>
    <h2>EX2</h2>
    <?php
    function getMonth($n)
    {
        $months = [
            1 => "Janvier", 2 => "Février", 3 => "Mars",
            4 => "Avril", 5 => "Mai", 6 => "Juin",
            7 => "Juillet", 8 => "Août", 9 => "Septembre",
            10 => "Octobre", 11 => "Novembre", 12 => "Décembre"
        ];

        return $months[$n];
    }

    echo getMonth(5); // Mai
    ?>
    <br> <hr>
    <?php
    function getSquares(...$numbers)
    {
        sort($numbers); // ترتيب تصاعدي

        foreach ($numbers as $n) {
            echo $n . "² = " . ($n * $n) . "<br>";
        }
    }

    getSquares(5, 1, 8, 6);
    ?>
    
    <br> <hr> <br>
    
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <td cellpadding="10"></td>
    <?php
    $n=9;
    for ($j=2; $j<=$n; $j++):?>
            <td><?=$j?></td>
    <?php endfor;?>
        </tr>
    <?php
    for ($i=2; $i<=$n; $i++):?>
            <tr>
                <td><?=$i?></td>
                <?php
                for ($x=2; $x<=$n; $x++):?>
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
    <br> <hr>
    <?php
    function swap(&$a, &$b)
    {
        $temp = $a;
        $a = $b;
        $b = $temp;
    }

    $x = 5;
    $y = 10;

    swap($x, $y);

    echo "x = $x <br> y = $y";
    ?>
    
</body>
</html>