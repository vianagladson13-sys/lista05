<?php
/*Um cinema deseja classificar um filme conforme sua idade mínima. Armazene:
● a idade do espectador.

Condição:
● Se a idade for menor que 12 anos, exiba Filme Infantil.
● Senão, se for menor que 18 anos, exiba Filme para Adolescentes.
● Caso contrário, exiba Filme para Adultos.

Ao final, exiba:
● Idade
● Categoria

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo na
tela: Infantil, adolescentes e adultos
*/

$idade = 15;

if ($idade < 12 && $idade <= 100) {
    $categoria = "Filme infantil";
} elseif ($idade < 18) {
    $categoria = "Filme para adolescente";
} elseif ($idade > 18) {
    $categoria = "Filme para adultos";
} else {
    $categoria = "dados invalidos";
}

echo ("Idade: " . $idade . "<br>");
echo ("Categoria: " . $categoria . "<br>");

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