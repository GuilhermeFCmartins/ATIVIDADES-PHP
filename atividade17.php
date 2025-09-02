<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>

<body>

    <form method="post">
        <label>Dia:</label>
        <input type="number" name="dia" min="1" max="31" required>
        <label>Mês:</label>
        <input type="number" name="mes" min="1" max="12" required>
        <label>Ano:</label>
        <input type="number" name="ano" min="1" required>
        <button type="submit">Validar</button>
    </form>


    <?php
    if (isset($_POST['dia'], $_POST['mes'], $_POST['ano'])) {
        $dia = (int) $_POST['dia'];
        $mes = (int) $_POST['mes'];
        $ano = (int) $_POST['ano'];

        if (checkdate($mes, $dia, $ano)) {
            echo "A data $dia/$mes/$ano é VÁLIDA.";
        } else {
            echo "A data $dia/$mes/$ano é INVÁLIDA.";
        }
    }
    ?>



</body>

</html>