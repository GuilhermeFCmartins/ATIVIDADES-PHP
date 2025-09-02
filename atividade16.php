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
            <h2>Poder de voto!</h2>
            <label>Digite sseu nome:</label>
            <input type="text" name="name" required>
            <br><br>
            <label>Digite sua idade:</label>
            <input type="number" name="idade" required>
            <br><br>
            <button type="submit">Verificar</button>
        </form>
    </form>

    <hr>

    <?php


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $idade = $_POST["idade"];
    }
    if ($idade >= 18) {

        echo "<h3> $name, você tem $idade e já pode votar, bom voto!";
    } else {
        echo "<h3>$name, você é menor de idade e não pode votar";
    }



    ?>
</body>

</html>