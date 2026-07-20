<?php
/*Uma loja oferece descontos conforme o valor da compra. Armazene:
● nome do cliente e valor da compra.

Condição:
● R$ 1.000 ou mais → 15% de desconto
● R$ 500 ou mais → 10%
● R$ 200 ou mais → 5%
● abaixo disso → Sem desconto

Calcule:
● valor do desconto;
● valor final.

Ao final, exiba:
● Cliente
● Valor da compra
● Desconto
● Valor final

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na
tela: 15%, 10%, 5% e sem desconto
*/

$nomeCliente = "Gladson";
$valorCompra = 500;

if ($valorCompra >= 1000) {
    $percentualDesconto = 15;
} elseif ($valorCompra >= 500) {
    $percentualDesconto = 10;
} elseif ($valorCompra >= 200) {
    $percentualDesconto = 5;
} else {
    $percentualDesconto = 0;
}
$valorDesconto = $valorCompra * ($percentualDesconto / 100);

$valorFinal = $valorCompra - $valorDesconto;


echo ("Nome do cliente: " . $nomeCliente . "<br>");
echo ("Valor da compra: " . $valorCompra . "<br>");
echo ("Desconto: " . $valorDesconto . "<br>");
echo ("Valor final: " . $valorFinal . "<br>");


?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>compras</title>
</head>

<body>
    <h3> Detalhes da compra</h3>
</body>






</html>