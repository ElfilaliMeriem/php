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
    if(isset($_SESSION["n"])):
    ?>
    <h2>page</h2>
    <p><p>Le nom : <?= $_SESSION["n"]?></p></p>
    <form action="" method="POST">
        <input type="submit" value="deconected" name="dc">
    </form>
    <?php 
    if (isset($_POST["dc"])) {
        session_destroy();
        header("location:logine.php");
    }
    else : header("location:logine.php");
    endif;
    ?>
</body>
</html>