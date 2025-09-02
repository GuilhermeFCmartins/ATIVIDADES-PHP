<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <!-- Formulário HTML -->
    <form method="post" action="">

        <label>Digite um número, vamos ver quais são os numeros da sequencia Fibonacci até ele:</label>
        <input type="number" name="numero" required><br><br>

        <input type="submit" value="Enviar">
    </form>

    <hr>

    <?php
    if ($_SERVER['numero']) {
        $numero = (int) $_POST['numero'];

        $anterior = 0;
        $atual = 1;

        echo "Sequência de Fibonacci até $numero:<br>";

        while ($anterior <= $numero) {
            echo $anterior . " ";
            $proximo = $anterior + $atual;
            $anterior = $atual;
            $atual = $proximo;
        }
    }
    ?>

</body>

</html>