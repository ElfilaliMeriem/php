<?php
try{
    $db = new PDO("mysql:host=localhost;dbname=db_dev104_v1","root","2011");

}catch(PDOException $e){
    echo "erreur" . $e->getMessage();
}

?>