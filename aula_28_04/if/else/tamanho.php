<?php 
$funcionarios = 51;
if ($funcionarios < 50) {
    echo " Empresa de pequeno porte";
}
elseif ($funcionarios < 100){
    echo "Empresa de medio";
}
else {
    echo "Empresa de grande porte";
}
?>