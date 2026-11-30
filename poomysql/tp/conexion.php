<?php
try{
    $dsn="mysql:host=localhost;dbname=gestionStock";
    $db= new PDO($dsn, "root","2011");
}catch(PDOException $e){
    echo "erreur". $e->getMessage();
}
?>