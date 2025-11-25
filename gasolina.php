<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Posto de Combustível</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Calcular valor a pagar</h2>

    <form method="post">

        <label>Litros vendidos:</label>
        <input type="number" name="litros" step="0.01" required><br><br>

        <label>Tipo de combustível:</label>
        <select name="tipo" required>
            <option value="A">Álcool</option>
            <option value="G">Gasolina</option>
        </select><br><br>

        <button type="submit">Calcular</button>

    </form>

    <hr>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $litros = $_POST["litros"];
        $tipo = $_POST["tipo"];


        $precoAlcool = 3.00;
        $precoGasolina = 5.00;


        if ($tipo == "A") {
            $preco = $precoAlcool;

            if ($litros <= 20) {
                $desconto = 0.03;
            } else {
                $desconto = 0.05;
            }
        } else {
            $preco = $precoGasolina;

            if ($litros <= 20) {
                $desconto = 0.04;
            } else {
                $desconto = 0.06;
            }
        }


        $valorBruto = $litros * $preco;
        $valorDesconto = $valorBruto * $desconto;
        $valorFinal = $valorBruto - $valorDesconto;

        echo "<h3>Resultado:</h3>";
        echo "Valor sem desconto: <strong>R$ $valorBruto</strong><br>";
        echo "Desconto aplicado: <strong>R$ $valorDesconto</strong><br>";
        echo "Valor a pagar: <strong>R$ $valorFinal</strong><br>";
    }

    ?>

</body>

</html>