<?php
/*
Uma empresa deseja identificar o tempo de casa dos funcionários. Armazene: 
● nome; e anos trabalhados. 

Condição: 
● menos de 1 ano → Recém-contratado 
● menos de 5 anos → Funcionário Júnior 
● menos de 10 anos → Funcionário Pleno 
● acima disso → Funcionário Sênior 

Ao final, exiba: 
● Nome 
● Tempo de empresa 
● Categoria 

Testes:  
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na 
tela: Recém-contratado, Funcionário Júnior, Funcionário Pleno Funcionário 
Sênior. 
*/

$nome = "Gladson";
$anosTrabalhados = 14;

if ($anosTrabalhados < 1) {
    $categoria = "Recem-contratado";
} elseif ($anosTrabalhados < 5) {
    $categoria = "Funcionario júnior";
} elseif ($anosTrabalhados < 10) {
    $categoria = "Funcionario Pleno";
} else {
    $categoria = "Funcionario Sênior";
}

echo "<strong> Nome funcionario : </strong> $nome <br>";
echo "<strong> Tempo de empresa :</strong> $anosTrabalhados <br>";
echo "<strong> Categoria do funcionario : </strong> $categoria <br>";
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