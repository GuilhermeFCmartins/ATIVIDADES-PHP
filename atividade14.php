<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <form method="post">
        <label>Digite um ano para verificar se ele é bissexto:</label>
        <input type="text" name="numero" required></input>
        <button type="submit">Enviar</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $numero = $_POST["numero"];

        if ($numero % 4 === 0 && $numero % 10 != 0) {
            echo "<h3>$numero é um ano bissexto";
        } else {
            echo "<h3>$numero não é um ano bissexto";
        }
    }

    ?>

</body>

</html>