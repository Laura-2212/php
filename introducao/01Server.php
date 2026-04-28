<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>informaçoes</title>
</head>
<body>
    <h1>Informaçoes do cliente</h1>


    <?php 
    $nome = "Pedro";
    $idade = 17;
    $telefone = "8832939221";
    $estadoCivil = true;

    echo " <strong>seu nome é</strong>: $nome <br>
    sua idade é: $idade <br>
    seu telefone é: $telefone <br>
    casado: ", ($estadoCivil ? 'sim' : 'não');
    
?>
</body>
</html>


