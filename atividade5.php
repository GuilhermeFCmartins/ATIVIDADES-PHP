<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <!-- Formulário HTML -->
    <form method="post" action="">
        <form method="post">
            <label>Digite o primeiro número:</label>
            <input type="number" name="numero1" required>
            <br><br>
            <label>Digite o segundo número:</label>
            <input type="number" name="numero2" required>
            <br><br>
            <button type="submit">Verificar</button>
        </form>
    </form>

    <hr>

    <?php
    function somaDivisores($numero)
    {
        $soma = 0;
        for ($i = 1; $i <= $numero / 2; $i++) {
            if ($numero % $i == 0) {
                $soma += $i;
            }
        }
        return $soma;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero1 = $_POST["numero1"];
        $numero2 = $_POST["numero2"];

        $soma1 = somaDivisores($numero1);
        $soma2 = somaDivisores($numero2);

        if ($soma1 == $numero2 && $soma2 == $numero1) {
            echo "<h3>$numero1 e $numero2 são números amigos!</h3>";
        } else {
            echo "<h3>$numero1 e $numero2 NÃO são números amigos.</h3>";
        }
    }
    ?>
</body>

</html>