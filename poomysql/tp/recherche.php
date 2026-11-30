<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="recherche.php" method="post">
    <fieldset>
        <legend>Indique un critére de recherche:</legend>
        <pre>
    <input type="radio" name="recherche" id="ref" value="Réf"><label for="ref">Réference</label>    <input type="radio" name="recherche" id="qtt" value="quantité"><label for="qtt">Quantite</label>
    <input type="radio" name="recherche" id="des" value="désignation"><label for="des">Désignation</label>  <input type="radio" name="recherche" id="pr" value="prix"><label for="pr">Prix</label>
    <input type="radio" name="recherche" id="date" value="dateCréation"><label for="date">Dte Creation</label>
    <input type="search" name="rechercheProduit"> <input type="submit" value="rechercher" name="recher">
        </pre>
    </fieldset>
    </form><br>
    <form action="recherche.php" method="post">
        <label for="ref">Rechercher par catégorie</label> 
        <select name="categorie" id="cat" >
            <option value="Electrique" selected disabled>Electrique</option>
            <option value="Electrique">Electrique</option>
            <option value="Nettoyage" >Nettoyage</option>
            <option value="Cosmétique" >Cosmétique</option>
        </select>
        <input type="submit" value="Ok" name="rech_slect">
    </form><br>
    
    <?php
    require_once("conexion.php");
    if (isset($_POST["recher"])):?>
        <?php if (!empty($_POST["recherche"])){
        $rch=$_POST["recherche"];
        $rchPrd =trim($_POST["rechercheProduit"]) ;
            $stm=$db->prepare("select * from Produit where désignation like '%$rchPrd%' or $rch = ?");
            $stm->execute([$rchPrd]);
            $t=$stm->fetchAll();
            }else{
                $stm=$db->prepare("select * from Produit");
                $stm->execute();
                $t=$stm->fetchAll();
            }?>
            
    <table border="1">
        <tr>
            <th>Réference</th>
            <th>designation</th>
            <th>Catégorie</th>
            <th>prix</th>
            <th>quatite</th>
            <th>Date de création</th>
        </tr>
        <?php foreach($t as $rech):?>
        <tr>
            <td><?= $rech[0]?></td>
            <td><?= $rech[1]?></td>
            <td><?= $rech[2]?></td>
            <td><?= $rech[3]?></td>
            <td><?= $rech[4]?></td>
            <td><?= $rech[5]?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
    <?php if (isset($_POST["rech_slect"])):?>
        <?php if (empty($_POST["categorie"])){
            $stm=$db->prepare("select * from Produit");
                $stm->execute();
                $t=$stm->fetchAll();
        }else{
            $cat = $_POST["categorie"];
            $stm=$db->prepare("select * from Produit where catégorie = ?");
            $stm->execute([$cat]);
            $t=$stm->fetchAll();
        } ?>
        <table border="1">
        <tr>
            <th>Réference</th>
            <th>designation</th>
            <th>Catégorie</th>
            <th>prix</th>
            <th>quatite</th>
            <th>Date de création</th>
        </tr>
        <?php foreach($t as $rech):?>
        <tr>
            <td><?= $rech[0]?></td>
            <td><?= $rech[1]?></td>
            <td><?= $rech[2]?></td>
            <td><?= $rech[3]?></td>
            <td><?= $rech[4]?></td>
            <td><?= $rech[5]?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif;?>
</body>
</html>