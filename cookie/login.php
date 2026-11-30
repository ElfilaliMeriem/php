<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if(isset($_POST["btn"])){
        if(trim(strtolower($_POST["pass"]))==="admin"){
            setcookie("n",$_POST["username"],time()+60*60*24);
            header("location:index.php");
        }
        else echo "error";
    }
    ?>
    <form action="login.php" method="POST">
        <fieldset>
            <legend>Inscription</legend>
            UserName : <input type="text" name="username" ><br></br>
            Password : <input type="password" name="pass" ><br></br>
            <input type="submit" value="Envoyer" name="btn">
        </fieldset>
    </form>
</body>
</html>