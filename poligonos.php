<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Polígonos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Digite até 5 lados (em cm)</h2>

<form method="POST">
    <input type="number" step="0.01" name="l1" placeholder="Lado 1"><br><br>
    <input type="number" step="0.01" name="l2" placeholder="Lado 2"><br><br>
    <input type="number" step="0.01" name="l3" placeholder="Lado 3"><br><br>
    <input type="number" step="0.01" name="l4" placeholder="Lado 4"><br><br>
    <input type="number" step="0.01" name="l5" placeholder="Lado 5"><br><br>

    <button type="submit">Calcular</button>
</form>

<hr>

<?php

if ($_POST) {

    
    $lados = [];

    if (!empty($_POST['l1'])) $lados[] = $_POST['l1'];
    if (!empty($_POST['l2'])) $lados[] = $_POST['l2'];
    if (!empty($_POST['l3'])) $lados[] = $_POST['l3'];
    if (!empty($_POST['l4'])) $lados[] = $_POST['l4'];
    if (!empty($_POST['l5'])) $lados[] = $_POST['l5'];

    $qtde = count($lados);

    echo "<h3>Lados informados: $qtde</h3>";

    
    if ($qtde < 3) {
        echo "<strong>NÃO É UM POLÍGONO.</strong>";
        exit;
    }

    if ($qtde > 5) {
        echo "<strong>POLÍGONO NÃO IDENTIFICADO.</strong>";
        exit;
    }

   
    if ($qtde == 3) {
        echo "Figura: <strong>TRIÂNGULO</strong><br>";

        $a = $lados[0];
        $b = $lados[1];
        $c = $lados[2];

       
        $p = ($a + $b + $c) / 2;
        $area = sqrt($p * ($p - $a) * ($p - $b) * ($p - $c));

        echo "Área: " . number_format($area, 2) . " cm²";
    }

    
    if ($qtde == 4) {
        echo "Figura: <strong>QUADRADO</strong><br>";

        
        $lado = $lados[0];
        $area = $lado * $lado;

        echo "Área: " . number_format($area, 2) . " cm²";
    }

    
    if ($qtde == 5) {
        echo "Figura: <strong>PENTÁGONO</strong><br>";
        echo "Área não solicitada.";
    }
}

?>

</body>
</html>
