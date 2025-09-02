<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <!-- Formulário HTML -->
    <form method="post" action="">

        <label>Digite um número</label>
        <input type="number" name="numero" required><br><br>

        <input type="submit" value="Enviar">
    </form>

    <hr>

    <?php
    // Verifica se o formulário foi enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $numero = $_POST["numero"];


        $pares = $numero / 2;

        if ($numero % 2 == 0) {
            echo "Olá, é um numero par";
            echo "a quantiedade de pares é de $pares";
        } else {
            echo "Olá, é um numero impar, ";
            $pares = $pares - 0.5;
            echo "a quantidade de pares é de $pares";
        }


        echo "<br>Obrigado<br>";
    }

    ?>

</body>

</html>