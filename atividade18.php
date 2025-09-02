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
            <h2>qual é o maior número:</h2>
            <label>Digite o primerio numero:</label>
            <input type="float" name="numero1" required>
            <br><br>
            <label>Digite o segundo numero:</label>
            <input type="float" name="numero2" required>
            <br><br>
            <label>Digite o terceiro numero:</label>
            <input type="float" name="numero3" required>
            <br><br>
            <button type="submit">Verificar</button>
        </form>
    </form>

    <hr>

    <?php


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numero1 = $_POST["numero1"];
        $numero2 = $_POST["numero2"];
        $numero3 = $_POST["numero3"];


        if ($numero1 === $numero2) {
            echo "<h3>os numeros $numero1 e $numero2 são iguais.";
        } elseif ($numero1 === $numero3) {
            echo "<h3>os numeros $numero1 e $numero3 são iguais.";
        } elseif ($numero2 === $numero3) {
            echo "<h3>os numeros $numero2 e $numero3 são iguais.";
        } elseif ($numero1 > $numero2 & $numero3) {
            echo "<h3> $numero1 é o maior número";
        } elseif ($numero2 > $numero3 & $numero1) {
            echo "<h3> $numero2 é o maior número";
        } else {
            echo "<h3> $numero3 é o maior número";
        }
    }

    ?>
</body>

</html>