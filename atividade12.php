<?php
/*
Crie um programa que classifique o IMC de uma pessoa. Armazene: 
● nome; 
● IMC (não precisa calcular, informe um valor direto). 

Condição: 
● abaixo de 18,5 → Abaixo do peso 
● abaixo de 25 → Peso ideal 
● abaixo de 30 → Sobrepeso 
● acima disso → Obesidade 

Ao final, exiba: 
● Nome 
● IMC 
● Classificação 

Testes:  
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na 
tela: Abaixo do peso, peso ideal, sobrepeso, obesidade. 
*/
$nome = "Gladson";
$imc = 30;


if ($imc < 18.5) {
    $classificacao = "Abaixo do peso";
} elseif ($imc < 25) {
    $classificacao = "Peso ideal";
} elseif ($imc < 30) {
    $classificacao = "Sobrepeso";
} else {
    $classificacao = "Obesidade";
}

echo "<strong>Nome:</strong>  $nome <br>";
echo "<strong>IMC:</strong>  $imc <br>";
echo "<strong>Classificação:</strong>  $classificacao";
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