<?php
require_once("ordinateur.php");
$or1=new Ordinateur("hp",3800);
$or2=new Ordinateur("lenovo",3400);
$prix = $or1->getPrix()+100;
$or1->setPrix($prix);
echo $or1->afficher();
echo $or2->afficher();
?>