<?php
/*Crie um programa que classifique uma pessoa conforme sua idade. Armazene:
● nome e idade.

Condição:
● até 11 anos → Criança
● até 17 anos → Adolescente
● até 59 anos → Adulto
● acima disso → Idoso

Ao final, exiba:
● Nome
● Idade
● Classificação

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na
tela: Criança, Adolescente, Adulto, Idoso.
*/
$nome = "Gladson";
$idade = 111;

if ($idade < 0 || $idade > 100) {
    $classificacao = "Dados inválidos";
} elseif ($idade <= 11) {
    $classificacao = "Criança";
} elseif ($idade <= 17) {
    $classificacao = "Adolescente";
} elseif ($idade <= 59) {
    $classificacao = "Adulto";
} else {
    $classificacao = "Idoso";
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="resultado">
        <h2>Resultado da Classificação</h2>
        <p><strong>Nome:</strong> <?php echo $nome; ?></p>
        <p><strong>Idade:</strong> <?php echo $idade; ?> anos</p>
        <p><strong>Classificação:</strong> <?php echo $classificacao; ?></p>
    </div>
</body>

</html>