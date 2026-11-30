<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form action="" method="post">
    <label for="c">CIN:</label>
    <input type="text" name="cin" id="c"><?php
if (isset($_POST["valider"])){
    if (!empty($_POST["cin"])){
    $c = preg_match("/^[A-Z]{2}\d+/",$_POST["cin"]);
if (!$c){
    echo "cin no valide";
}}}
?>
    <br><br>
    <label for="n">Nom:</label>
    <input type="text" name="nom" id="n"><?php
if (isset($_POST["valider"])){
    if (!empty($_POST["nom"])){
    $nom = preg_match("/^[A-Z][a-z]{5,9}/",$_POST["nom"]);
if (!$nom){
    echo "nom no valide";
}}}
?>
    <br><br><label for="e">Email:</label>
    <input type="text" name="email" id="e">
    <?php
if (isset($_POST["valider"])){
    if (!empty($_POST["email"])){
    $email = preg_match("/^[A-Z|a-z|0-9]{6,8}@[a-z]{2,5}\.[a-z]{2,3}/",$_POST["email"]);
if (!$email){
    echo "email no valide";
}}}
?>
    <br><br>
    <label for="t">Tel:</label>
    <input type="text" name="tel" id="t">
    <?php
if (isset($_POST["valider"])){

    if (!empty($_POST["tel"])){
    $tel = preg_match("/^(06|07)[0-9]{8}$/",$_POST["tel"]);
if (!$tel){
    echo "tel no valide";
}}}
?>
    <br><br>
    <label for="m">Mode de passe:</label>
    <input type="text" name="mode" id="m">
    <?php
if (isset($_POST["valider"])){

    if (!empty($_POST["mode"])){
    $mode = preg_match("/[a-zA-Z0-9|\W]{8,}/",$_POST["mode"]);
if (!$mode){
    echo "mede de passe no valide";
}}}
?>
    <br><br>
    <label for="t">Comfirmation de mode de passe:</label>
    <input type="text" name="com" id="t">
    <?php
if (isset($_POST["valider"])){

    if (!empty($_POST["com"])){
    $com = preg_match("/[a-z&A-Z&0-9&\W]{8,}/",$_POST["com"]);
if (!$com and empty($mode) and $_POST["mode"]===$_POST["com"]){
    echo "mede de passe no valide";
}}}
?>
    <br><br>
    <input type="submit" value="valider" name="valider">
</form>

</body>
</html>