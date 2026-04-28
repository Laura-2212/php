<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 1</title>
</head>
<body>
    <h1>Atividade 1 sobre comparação e operaçoes</h1>
<?php 
$numero1 = 20;

$numero2 = 30;

$resultadoSoma = $numero1 + $numero2;

$resultadoSub = $numero1 - $numero2;

$maiorQue = $resultadoSoma >= 40;

// Criei as variaveis

echo "A soma do numero " . $numero1 . " e do numero " .  $numero2 . " é $resultadoSoma <br>";
echo "A subtração do numero " . $numero1 . " e do numero " .  $numero2 . " é $resultadoSub <br> <hr>";
// mostra os numero e depois o resultado
echo "O resultado da soma é > 40? <br>";
echo "Para Sim = 1 para vazio = Não <br>";
echo $maiorQue;
// Pergunta se o resultado da soma é maior que 40 e a resposta

?>
</body>
</html>