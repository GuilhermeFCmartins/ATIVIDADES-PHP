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

        if ($numero > 0) {
            echo "<p>O número $numero é MAIOR que zero.</p>";
        } elseif ($numero < 0) {
            echo "<p>O número $numero é MENOR que zero.</p>";
        } else {
            echo "<p>O número é IGUAL a zero.</p>";
        }
    }
    ?>

</body>

</html>