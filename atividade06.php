<?php
/*Uma escola deseja classificar o desempenho de um aluno de acordo com sua nota
final. Armazene:
● o nome do aluno e a nota final.

Condição:
● Se a nota for maior ou igual a 90, exiba Conceito A.
● Senão, se a nota for maior ou igual a 80, exiba Conceito B.
● Senão, se a nota for maior ou igual a 70, exiba Conceito C.
● Senão, se a nota for maior ou igual a 60, exiba Conceito D.
● Caso contrário, exiba Conceito E.

Ao final, exiba:
● Nome do aluno
● Nota
● Conceito

Testes:
● Para estar certo, aplique testes para ver todas as possibilidades aparecendo
na tela: A, B, C, D, E
*/
$nomeAluno = "Gladson";
$notaFinal = 90;

$conceito = "";

if ($notaFinal >= 90) {
    $conceito = "A";
} elseif ($notaFinal >= 80) {
    $conceito = "B";
} elseif ($notaFinal >= 70) {
    $conceito = "C";
} elseif ($notaFinal >= 60) {
    $conceito = "E";
}
echo ("Nome do aluno: " . $nomeAluno . "<br>");
echo ("Nota do aluno: " . $notaFinal . "<br>");
echo ("Conceito: " . $conceito . "<br>");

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