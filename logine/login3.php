<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex2 login</title>
</head>
<body>
    <fieldset>
        <form action="home3.php" method="post">
            <label for="che">Langues : </label>
            <input type="checkbox" name="lan[]" id="de" value="Débutant">
            <label for="de">Débutant</label>
            <input type="checkbox" name="lan[]" id="mo" value="Moyen">
            <label for="mo">Moyen</label>
            <input type="checkbox" name="lan[]" id="ex" value="Expert">
            <label for="ex">Expert</label><br><br>
            <input type="submit" value="OK">
        </form>
    </fieldset>
</body>
</html>