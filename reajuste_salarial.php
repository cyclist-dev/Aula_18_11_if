<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reajuste Salarial</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Calcular Reajuste Salarial</h2>

<form method="post">
    <label>Salário atual:</label>
    <input type="number" name="salario" step="0.01" required>

    <button type="submit">Calcular Reajuste</button>
</form>

<hr>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $salario = $_POST["salario"];

   
    if ($salario <= 280) {
        $percentual = 20;
    } 
    else if ($salario > 280 && $salario <= 700) {
        $percentual = 15;
    } 
    else if ($salario > 700 && $salario <= 1500) {
        $percentual = 10;
    } 
    else {
        $percentual = 5;
    }

    
    $aumento = ($salario * $percentual) / 100;
    $novoSalario = $salario + $aumento;

   
    echo "<h3>Resultados:</h3>";
    echo "Salário antes do reajuste: <strong>R$ $salario</strong><br>";
    echo "Percentual aplicado: <strong>$percentual%</strong><br>";
    echo "Valor do aumento: <strong>R$ $aumento</strong><br>";
    echo "Novo salário: <strong>R$ $novoSalario</strong><br>";
}

?>

</body>
</html>
