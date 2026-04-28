<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tabuada</title>
</head>
<body>
    <h1>Tabuada</h1>
    <?php 
    $numero = 2;
    echo "<table border = '1'><tbody>";
    for ($i = 0; $i <= 10; $i++) {
        echo "<tr>";
        echo "<td>$numero x $i = " . ($numero * $i) . "</td><br>";
        echo "</tr>";
    }
    echo "</tbody></table>";
    ?>
</body>
</html>