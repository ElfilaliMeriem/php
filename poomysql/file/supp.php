<?php
require_once("conexion.php");
$id = $_GET["ref"];
$a=$db->prepare("delete from stagiaire where id = $id");
$a->execute();
header('Location:index.php');
?>