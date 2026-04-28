<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While</title>
</head>
<body>
    <h1>Site da empresa</h1>
    <?php 
    $contador = 1;

    while ($contador <= 10) {
	echo "Funcionário número $contador <br>";
	$contador++;
    
}
 echo "<hr>";
    for ($i = 1; $i <=29; $i++){
        echo "ano $i da empresa <br>";
    }
    ?>
</body>
</html>