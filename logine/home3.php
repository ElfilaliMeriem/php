<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Inscription</h1>
    <?php
    foreach ($_POST["lan"] as $lang)
    echo "<ul><li>".$lang."</li></ul>";
    ?>
</body>
</html>