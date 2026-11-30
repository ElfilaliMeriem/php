<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ex2 login</title>
</head>
<body>
    <fieldset>
        <form action="home2.php" method="post">
            <label for="ni">Niveau</label>
            <select name="Niveau[]" id="ni" multiple>
                <option value="Bac">Bac</option>
                <option value="Deug">Deug</option>
                <option value="Licence">Licence</option>
            </select><br>
            <input type="submit" value="OK">
        </form>
    </fieldset>
</body>
</html>