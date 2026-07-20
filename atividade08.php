<?php
/*Uma empresa deseja classificar o desempenho mensal de um vendedor. Armazene:

    ● o valor das vendas.

Condição:
● Se vendeu R$ 10.000 ou mais, exiba Excelente.
● Senão, se vendeu R$ 5.000 ou mais, exiba Bom.
● Caso contrário, exiba Precisa Melhorar.

Ao final, exiba:
● Valor vendido
● Desempenho
*/
$nomeVendedor = "Gladson";
$valorVendas = 5000;

if ($valorVendas >= 10000) {
    $desempenho = "Excelente";
} elseif ($valorVendas >= 5000) {
    $desempenho = "bom";
} else {
    $desempenho = "Precisa melhorar";
}
echo ("Nome do vendedor: " . $nomeVendedor . "<br>");
echo ("Valor das vendas: " . $valorVendas . "<br>");
echo ("Desempenho: " . $desempenho . "<br>");



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>