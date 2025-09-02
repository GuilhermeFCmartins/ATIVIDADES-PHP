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

        $divisores = $numero - 1;
        $somaDivisores = 0;
        while ($divisores > 0) {

            $resto = $numero % $divisores;
            if ($resto == 0) {
                echo "<h3>$divisores é um divisor";
                $somaDivisores = $divisores + $somaDivisores;
            }
            $divisores--;

        }
        if ($somaDivisores == $numero) {
            echo "<h3>a soma dos divisores é $somaDivisores e ele é um número perfeito.";
        } else {
            echo "<h3>a soma dos divisores é $somaDivisores e ele não é um número perfeito.";
        }
    }
    ?>

</body>

</html>