<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <form method="post">
        <label>Digite uma temperatura para converter ela:</label>
        <input type="text" name="numero" required></input>
        <button type="submit">temperatura</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $numero = $_POST["numero"];

        $conversao = $numero * 1.8 + 32;

        echo "<br>Temperatura convertida: $conversao<br>";
    }
    ?>

</body>

</html>