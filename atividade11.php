<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <form method="post">
        <label>Digite uma palavra:</label>
        <input type="text" name="palavra" required>
        <button type="submit">Verificar</button>
    </form>

    <hr>

    <?php
    if ($_SERVER['palavra']) {
        $palavra = strtolower($_POST['palavra']); // deixa tudo minúsculo
        $invertida = strrev($palavra); // inverte a string

        if ($palavra === $invertida) {
            echo "$palavra é um palíndromo!";
        } else {
            echo "$palavra NÃO é um palíndromo!";
        }
    }
    ?>

</body>

</html>