<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peso Ideal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form method="post">
        <label>Altura:</label>
        <input name="altura" placeholder="Ex: 1.70" required></input><br><br>


        <label>Sexo:</label>
        <input type="radio" name="sexo" value="fem" required>Feminino<br>
        <input type="radio" name="sexo" value="masc" required>Masculino<br>

        <button type="submit">Calcular</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $altura = floatval(value: $_POST["altura"]);
        $sexo = $_POST["sexo"];
        $pesoIdeal = 0;

        if ($sexo == "fem") {
            $pesoIdeal = (62.1 * $altura) - 44.7;
        } else if ($sexo == "masc") {
            $pesoIdeal = (72.7 * $altura) - 58;
        }
        echo "<h3> Peso Ideal: " . number_format(num: $pesoIdeal, decimals: 2) . "kg</h3>";
    }
    ?>
</body>

</html>