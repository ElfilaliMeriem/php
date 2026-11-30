<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php if(isset($_COOKIE["n"])):?>
        <p>Le nom: <?= $_COOKIE["n"]?></p>
        <a href="page.php">deconectid</a>
        
    <?php
    else: header("location:login.php");
    endif;
    ?>
</body>
</html>