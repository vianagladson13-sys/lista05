<?php
/*Uma empresa de internet deseja informar a velocidade contratada.
 Armazene:
● o nome do cliente;
● a velocidade do plano (em Mbps).

Condição:
● Se a velocidade for até 100 Mbps, exiba Plano Básico.
● Senão, se for até 300 Mbps, exiba Plano Intermediário.
● Senão, se for até 600 Mbps, exiba Plano Avançado.
● Senão, se for até 1.000 Mbps, exiba Plano Premium.
● Caso contrário, exiba Plano Empresarial.

Ao final, exiba:
● Nome do cliente
● Velocidade contratada
● Plano identificado

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na
tela: Plano Básico, Plano Intermediário, Plano Avançado, Plano Premium, Plano
Empresarial
*/
$nomeCliente = "Gladson";
$velocidade = 1000;

$plano = "";

if ($velocidade <= 100) {
    $plano = "Plano basico";
} elseif ($velocidade <= 300) {
    $plano = "Plano intermediario";
} elseif ($velocidade <= 600) {
    $plano = "Plano Avançado";
} elseif ($velocidade <= 1000) {
    $plano = "Plano premium";
} else {
    $plano = "Plano empresarial";
}

echo ("Nome do cliente: " . $nomeCliente . "<br>");
echo ("Velocidade da internet: " . $velocidade . "<br>");
echo ("Plano: " . $plano . "<br>");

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