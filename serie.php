<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau Associatif</title>
</head>
<body>
    <h1>Exercice</h1>
    <?php $employes = ["EO1"=>["Nom"=>"Ali", "Salaire"=>3000, "prime"=>500], "EO2"=>["Nom"=>"Sara", "Salaire"=>4000, "prime"=>800], "EO3"=>["Nom"=>"Youssef", "Salaire"=>3500, "prime"=>600]];?>
        <!-- Question numéro 1 -->
        <ul>
            <?php foreach ($employes as $key => $val):?>
                
                <li><?= $key . " : " . $val["Nom"] . " (Salaire : " . $val["Salaire"] . ", prime : " . $val["prime"] . ")" ?></li>
                <?php endforeach;?>
                
        </ul>
        <!-- Question numéro 2 -->
        <table border="1" cellpadding="10">
            <tr>
                <th>Code</th>
                <th> Nom </th>
                <th>Salaire</th>
                <th>Prime</th>
            </tr>
            <?php foreach ($employes as $key => $val):?>
                <tr>
                    <td><?= $key?></td>
                    <td><?= $val["Nom"]?></td>
                    <td><?= $val["Salaire"]?></td>
                    <td><?= $val["prime"]?></td>
                    
                </tr>
                <?php endforeach;?>
        </table>
        <br> <hr>
        <!-- Question numéro 3 -->
        <table border="1" cellpadding="10" >
            <tr>
                <th>Code</th>
                <th> Nom </th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Salaire Total</th>
            </tr>
            <?php foreach ($employes as $key => $val):?>
                <tr align="center">
                    <td><?= $key?></td>
                    <td><?= $val["Nom"]?></td>
                    <td><?= $val["Salaire"]?></td>
                    <td><?= $val["prime"]?></td>
                    <td><?= $val["Salaire"] + $val["prime"]?></td>
                </tr>
                <?php endforeach;?>
        </table>
        <br> <hr>
        <!-- Question numéro 4 -->
        <table border="1" cellpadding="10" >
            <tr>
                <th>Code</th>
                <th> Nom </th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Salaire Total</th>
            </tr>
            <?php foreach ($employes as $key => $val):?>
                <?php $total = $val["Salaire"] + $val["prime"]?>
                <tr align="center" style="background-color:<?=($total < 3800)? "#ff0000": "#00ff00";?>">
                    <td><?= $key?></td>
                    <td><?= $val["Nom"]?></td>
                    <td><?= $val["Salaire"]?></td>
                    <td><?= $val["prime"]?></td>
                    <td><?= $total?></td>
                </tr>
                <?php endforeach;?>
        </table>
        <!-- Question numéro 5 -->
        <?php foreach ($employes as $key => $val):?>
            <?php if ($val["Salaire"] > 3200):?>
                <p><?= $val["Nom"]. " gagne plus que 3200DH"?></p>
            <?php endif; ?>
        <?php endforeach;?>
                
        <!-- Question numéro 6 -->
        <h2>Les employes dont le total dépasse 4200 DH </h2>
        <table border="1" cellpadding="10" >
            <tr>
                <th>Code</th>
                <th> Nom </th>
                <th>Salaire</th>
                <th>Prime</th>
                <th>Salaire Total</th>
            </tr>
            <?php foreach ($employes as $key => $val):?>
                <?php $total = $val["Salaire"] + $val["prime"]?>
                <?php if ($total > 4200):?>
                    <tr align="center" >
                        <td><?= $key?></td>
                        <td><?= $val["Nom"]?></td>
                        <td><?= $val["Salaire"]?></td>
                        <td><?= $val["prime"]?></td>
                        <td><?= $total?></td>
                    </tr>
                <?php endif;?>
                <?php endforeach;?>
            </table>
            <br> <hr>
            <!-- Question numéro 7 -->
            <table border="1" cellpadding="10" >
                <tr>
                    <th>Code</th>
                    <th> Nom </th>
                    <th>Salaire</th>
                    <th>Prime</th>
                    <th>Salaire Total</th>
                    <th>Statut</th>
                </tr>
                <?php $ligne = 1;
                foreach ($employes as $key => $val):?>
                    <?php $total = $val["Salaire"] + $val["prime"]?>
                    <tr align="center" style="background-color:<?=($ligne%2==0)? "yellow": "#ff9900";?>">
                        <td><?= $key?></td>
                        <td><?= $val["Nom"]?></td>
                        <td><?= $val["Salaire"]?></td>
                        <td><?= $val["prime"]?></td>
                        <td><?= $total?></td>
                        
                        <td><?php if ($val["prime"] >= 700){echo "Bon employé";}
                    else{echo "Standard";}?></td>
                </tr>
                
                <?php $ligne += 1; 
                endforeach;?>
            </table>
            <br><br><br>
            <!-- Question numéro 8 -->
            <h2>Résumé</h2>
            <?php $n = 0; $T=0; $s=0;
            foreach ($employes as $key => $val){
                $T+=$val["Salaire"];
                $s+=$val["Salaire"];
                $n++;
            }?>
            <p>Nombre total d'employes : <?= $n ?></p>
            <p>Masse salaire totale : <?= $T ?> </p>
            <p>Moyenne des salaires : <?= $s/count($n)?></p>
</body>
</html>