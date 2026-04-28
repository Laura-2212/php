<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados</title>
</head>
<body>
    <?php
    $nome = "Pedro";
    $anosDeEmpressa = 2;
    $salario = 20000.00;
    $cargo = "desenvolvedor";
    $estadoCivil = true;
    ?>
    // criação das variaveis
    <h1>Dados do funcionario</h1>
    <?php
    echo "<strong>O nome é:</strong> $nome <br>
    <strong>Anos de empresa: </strong>$anosDeEmpressa <br>
    <strong>Salário:</strong> $salario <br>
    <strong>Cargo:</strong> $cargo <br>
    <strong>Casado:</strong> ", ($estadoCivil ? 'sim' : 'não');
    ?>
</body>
</html>