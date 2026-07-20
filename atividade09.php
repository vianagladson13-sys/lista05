<?php
/*
Um radar deseja informar a situação do motorista. Armazene:
● velocidade

Condição:
● até 60 km/h → Dentro do limite
● até 80 km/h → Atenção
● até 100 km/h → Multa leve
● acima de 100 km/h → Multa gravíssima

Ao final, exiba:
● Velocidade
● Situação

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na
tela: Dentro do limite, Atenção, Multa leve, Multa Gravíssima
*/
$velocidade = 80;

$situacao = "";

if ($velocidade <= 60) {
    $situacao = "Dentro do limite";
} elseif ($velocidade <= 80) {
    $situacao = "Atençao";
} elseif ($velocidade <= 100) {
    $situacao = "Multa leve";
} else {
    $situacao = "Multa gravissima";
}

echo ("Velocidade: " . $velocidade . "<br>");
echo ("Situação: " . $situacao . "<br>");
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