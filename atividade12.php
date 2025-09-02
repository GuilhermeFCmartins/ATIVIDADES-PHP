<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <form method="post">
        <label>Digite um texto:</label>
        <input type="text" name="texto" required>
        <button type="submit">Contar Vogais</button>
    </form>

    <hr>

    <?php
    if ($_SERVER['texto']) {
        $texto = strtolower($_POST['texto']); // deixa tudo minúsculo
        $vogais = ['a', 'e', 'i', 'o', 'u'];
        $contador = 0;

        for ($i = 0; $i < strlen($texto); $i++) {
            if (in_array($texto[$i], $vogais)) {
                $contador++;
            }
        }

        echo "O texto \"$texto\" possui $contador vogais.";
    }
    ?>

</body>

</html>