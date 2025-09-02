<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <!-- Formulário HTML -->
    <form method="post" action="">

        <label>Digite um número, vamos ver os divisores dele:</label>
        <input type="number" name="numero" required><br><br>

        <input type="submit" value="Enviar">
    </form>

    <hr>

    <?php
    // Verifica se o formulário foi enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $numero = $_POST["numero"];

        echo "<h3> divisores de $numero<h3>";

        $soma = 0;
        $contador = $numero;
        while ($contador != 0) {
            $contador + $soma = $soma;
            $contador--;
        }
        echo "o soma de todos o números é $soma";
    }
    ?>

</body>

</html>