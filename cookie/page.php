<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(isset($_COOKIE["n"])) :?>
        <h2>page</h2>
        <p>Le Nom : <?= $_COOKIE["n"]?></p>
    <form action="" method="POST">
        <input type="submit" value="deconected" name="dc">
    </form>
    <?php
    if(isset($_POST["dc"])){
        setcookie("n",$_COOKIE["n"],time()-1);
        header("location:login.php");
    }
    endif;
    ?>
</body>
</html>