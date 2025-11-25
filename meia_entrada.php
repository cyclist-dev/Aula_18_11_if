<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meia Entrada</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <h2>Verifique paga meia entrada:</h2>

        <form action="" method="post">

            <label for="idade">Idade:</label>
            <input type="number" name="idade" min="0" required>

            <label for="valorIngresso">Valor do ingresso:</label>
            <input type="number" name="valorIngresso" required>

            <button type="submit">Verificar</button>


        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $idade = $_POST["idade"];
        $valorIngresso = $_POST["valorIngresso"];
        $resultado = $valorIngresso / 2;
        $resultadoA = $valorIngresso - ($valorIngresso * 0.3);

        if ($idade <= 12) {
            echo "<h2>Paga meia, o valor final é R$<strong>$resultado</strong></h2>";
        } else if ($idade >= 12 && $idade <= 59) {
            echo "<h2>Paga inteira, o valor final é R$<strong>$valorIngresso</strong></h2>";
        } else  {
            echo "<h2>Desconto de 30% no ingresso, o valor final é R$<strong>$resultadoA</strong></h2>";
        }
    }

    ?>

</body>

</html>