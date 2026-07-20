<?php


$nomeAluno = "Gladson";
$notaFinal = 0;


if ($notaFinal >= 90 && $notaFinal <= 100) {
    $situacao = "Excelente";
} elseif ($notaFinal >= 70) {
    $situacao = "Bom";
} elseif ($notaFinal >= 60) {
    $situacao = "Regular";
} elseif ($notaFinal >= 0) {
    $situacao = "Reprovado";
} else {
    $situacao = "Nota inválida";
}


echo ("Nome do aluno: " . $nomeAluno . "<br>");
echo ("Nota: " . $notaFinal . "<br>");
echo ("Situação: " . $situacao . "<br>");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classificação de Nota</title>
</head>

<body>

</body>

</html>