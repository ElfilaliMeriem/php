<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    session_start();
    if(isset($_POST["btn"])){
        if (trim(strtolower($_POST["pass"])) ==="admin") {
            $_SESSION["n"]=$_POST["username"];
            header("location:index.php");
    }
    else
        echo "error";
    }
    ?>
    <form action="logine.php" method="POST">
        <fieldset>
            <legend>Inscription</legend>
            UserName : <input type="text" name="username" ><br></br>
            Password : <input type="password" name="pass" ><br></br>
            <input type="submit" value="Envoyer" name="btn">
        </fieldset>
    </form>
</body>
</html>