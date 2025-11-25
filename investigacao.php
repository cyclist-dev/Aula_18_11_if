<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Investigação</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Responda as perguntas (sim ou não)</h2>

<form method="post">

    <label>Telefonou para a vítima?</label>
    <select name="p1">
        <option value="nao">Não</option>
        <option value="sim">Sim</option>
    </select><br><br>

    <label>Esteve no local do crime?</label>
    <select name="p2">
        <option value="nao">Não</option>
        <option value="sim">Sim</option>
    </select><br><br>

    <label>Mora perto da vítima?</label>
    <select name="p3">
        <option value="nao">Não</option>
        <option value="sim">Sim</option>
    </select><br><br>

    <label>Devia para a vítima?</label>
    <select name="p4">
        <option value="nao">Não</option>
        <option value="sim">Sim</option>
    </select><br><br>

    <label>Já trabalhou com a vítima?</label>
    <select name="p5">
        <option value="nao">Não</option>
        <option value="sim">Sim</option>
    </select><br><br>

    <button type="submit">Ver Resultado</button>
</form>

<hr>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

   
    $total = 0;

    if ($_POST["p1"] == "sim") $total++;
    if ($_POST["p2"] == "sim") $total++;
    if ($_POST["p3"] == "sim") $total++;
    if ($_POST["p4"] == "sim") $total++;
    if ($_POST["p5"] == "sim") $total++;

    
    if ($total == 2) {
        $classificacao = "Suspeita";
    }
    else if ($total >= 3 && $total <= 4) {
        $classificacao = "Cúmplice";
    }
    else if ($total == 5) {
        $classificacao = "Assassino";
    }
    else {
        $classificacao = "Inocente";
    }

    echo "<h3>Classificação: <strong>$classificacao</strong></h3>";
}

?>

</body>
</html>
