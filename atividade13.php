<?php
/*
Uma companhia deseja classificar o consumo mensal. Armazene: 
● nome do cliente e consumo em kWh (sem cálculo, só informe). 

Condição: 
● até 100 kWh → Baixo consumo 
● até 200 kWh → Consumo moderado 
● até 400 kWh → Alto consumo 
● acima disso → Consumo muito alto 

Ao final, exiba: 
● Cliente 
● Consumo 
● Classificação 

Testes:  
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na 
tela: Baixo consumo, consumo moderado, alto consumo, consumo muito alto. 
*/

$nomeCliente = "Gladson";
$consumoKwh = 259;

if ($consumoKwh <= 100) {
    $classificacao = "Baixo consumo";
} elseif ($consumoKwh <= 200) {
    $classificacao = "Consumo moderado";
} elseif ($consumoKwh <= 400) {
    $classificacao = "Alto consumo";
} else {
    $classificacao = "Consumo muito alto";
}
echo "<strong> Nome cliente :</strong>  $nomeCliente <br>";
echo "<strong> Consumo :</strong>  $consumoKwh <br>";
echo "<strong> Classificação :</strong>  $classificacao <br>";
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>