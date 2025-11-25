<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Classificação de Triângulos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Classifique um triângulo</h2>

<form method="POST">
    Lado 1: <input type="number" step="0.01" name="l1"><br><br>
    Lado 2: <input type="number" step="0.01" name="l2"><br><br>
    Lado 3: <input type="number" step="0.01" name="l3"><br><br>

    <button type="submit">Classificar</button>
</form>

<hr>

<?php

if ($_POST) {

    $a = $_POST['l1'];
    $b = $_POST['l2'];
    $c = $_POST['l3'];

   
    if (empty($a) || empty($b) || empty($c)) {
        echo "<strong>Preencha os 3 lados!</strong>";
        exit;
    }

    echo "<h3>Lados: $a, $b, $c</h3>";

   
    if ($a == $b && $b == $c) {
        echo "<strong>Triângulo Equilátero</strong>";
    } 
    else if ($a == $b || $a == $c || $b == $c) {
        echo "<strong>Triângulo Isósceles</strong>";
    } 
    else {
        echo "<strong>Triângulo Escaleno</strong>";
    }
}

?>

</body>
</html>
