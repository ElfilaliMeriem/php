<?php
try{
    $db = new PDO("mysql:host=localhost;dbname=stagiaire","root","2011");

}catch(PDOException $e){
    echo "erreur" . $e->getMessage();
}

?>