<?php
/*
Uma escola deseja informar o período das aulas. Armazene: 
● horário de entrada (somente a hora em números inteiros). 

Condição: 
● das 6 às 11 → Manhã 
● das 12 às 17 → Tarde 
● das 18 às 22 → Noite 
● qualquer outro horário → Fora do período escolar 

Ao final, exiba: 
● Horário informado 
● Período 

Testes:  
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na 
tela: Manhã, Tarde, Noite, Fora do período escolar
*/

$horarioEntrada = 15;

if ($horarioEntrada >= 6 && $horarioEntrada <= 11) {
    $periodo = "Manha";
} elseif ($horarioEntrada >= 12 && $horarioEntrada <= 17) {
    $periodo = "Tarde";
} elseif ($horarioEntrada >= 18 && $horarioEntrada <= 22) {
    $periodo = "Noite";
} else {
    $periodo = "Fora do periodo escolar";
}

echo "<strong> Horário informado: </strong>  $horarioEntrada  horas <br>";
echo "<strong> Período: </strong>  $periodo   <br>";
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