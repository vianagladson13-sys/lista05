<?php
/*Um aplicativo deseja informar como está o clima. 

Armazene:
● temperatura.

Condição:
● abaixo de 15°C → Frio
● até 25°C → Agradável
● até 35°C → Quente
● acima disso → Muito quente

Ao final, exiba:
● Temperatura
● Situação

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na
tela: Frio, Agradável, Quente, Muito quente
*/
$temperatura = 30;

$situacao = "";

if ($temperatura < 15) {
    $situacao = "Frio";
} elseif ($temperatura <= 25) {
    $situacao = "Agradavel";
} elseif ($temperatura <= 35) {
    $situacao = "Quente";
} else {
    $situacao = "Muito quente";
}

echo ("Temperatura: " . $temperatura . "<br>");
echo ("Situação: " . $situacao . "<br>");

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