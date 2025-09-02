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
            <h2>Calcular IMC!</h2>
            <label>Digite seu peso:</label>
            <input type="float" name="peso" required>
            <br><br>
            <label>Digite sua altura:</label>
            <input type="float" name="altura" required>
            <br><br>
            <button type="submit">Verificar</button>
        </form>
    </form>

    <hr>

    <?php


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $peso = $_POST["peso"];
        $altura = $_POST["altura"];

        $imc = $peso / ($altura * $altura);


        echo "<h3>Seu IMC é $imc  e você está abaixo do peso</h3>";
    }
    ?>
</body>

</html>