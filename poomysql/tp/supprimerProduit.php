<?php
require_once("conexion.php");
$id = $_GET["ref"];
$a=$db->prepare("delete from Produit where Réf = $id");
$a->execute();
header('Location:listeProduits.php');
?>
