<?php

try{
    $dsn="mysql:host=localhost;dbname=club";
    $db= new PDO($dsn, "root","2011");
    $id=$_GET['id'];
    $stm=$db->prepare("delete from Etudiant where id_etudiant = $id");
    $stm->execute();
    header('Location:index.php');
    
}catch(PDOException $e){
    echo "erreur".$e->getMessage();
}
?>