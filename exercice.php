<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice</title>
    
</head>
<body>
    <h1>Ex1</h1>
    <div class="container">
        <table border="1" cellspacing="0">
            <tr>
                <th>Nom</th>
                <th>Note</th>
            </tr>
        <?php 
        $noms=["Meriem", "Hajar", "Ayoub", "Abdelilah", "Abdelhaq", "Salma", "Wijdan"];
        $notes=[12,20,18,20,19,16,17];
        for ($i=0; $i<=6; $i++):?>
        <tr height="20">
            <td width="80"><?=$noms[$i]?></td>
            <td width="80"><?=$notes[$i]?></td>
        </tr>
        <?php endfor ?>
        <?php
        $Somme=0;
        foreach ($notes as $note){
            $Somme+=$note;
            }
            ?>
        <?php
        $max=$notes[0];
        $N=$noms;
        for ($i=0; $i<=6; $i++):?>
            <?php
            if ($max < $notes[$i]){
                $max=$notes[$i];
                $N=$noms[$i];
                }?>
        <?php endfor ?>
        
        
    </table>
    <p>Moyenne: <?=$Somme/7?></p>
    <p>Le meilleur: <?=$N?></p>
    </div>
    <br><hr>
    <h1>Ex2</h1>
    <?php
    $classes = [[11, 16, 8, 28], [14,15,3,10], [9,20,19,16], [4, 20, 18, 16], [15, 13, 12, 11]];
    ?>

    <table border="1">
        <tr>
            <th>Classes</th>
            <th colspan="<?=count($classes[0]);?>">Notes</th>
            <th>Moyenne</th>
        </tr>
        
        <?php for ($i=0; $i<count($classes); $i++):?>
        <tr>
            <td>Classe<?=$i+1;?></td>
            <?php $s=0;$m=0;
            foreach ($classes[$i] as $val):?>
            <td><?=$val;?></td>
            <?=$s+=$val;?>
            <?php endforeach;?>
            <?php $moy += $s/count($classes);
            $m += $moy;?>
            <td><?= $moy ?></td>
        </tr>
        <?php endfor;?>
        <tr>
            <td colspan="3"><?=$m?></td>
        </tr>
        

    </table>


</body>
</html>