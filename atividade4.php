<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <!-- Formulário HTML -->
    <form method="post" action="">

        <label>Digite um número, vamos calcular o fatorial dele:</label>
        <input type="number" name="numero" required><br><br>

        <input type="submit" value="Enviar">
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero = $_POST["numero"];
        $fatorial = 1;

        for ($i = 1; $i <= $numero; $i++) {
            $fatorial *= $i;
        }

        echo "<h3>Fatorial de $numero é: $fatorial</h3>";
    }
    ?>
</body>
</html>