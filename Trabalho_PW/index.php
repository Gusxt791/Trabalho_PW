<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 1</title>
</head>
<body>
    <h1>Questão_1</h1>

    <?php

      $nome = 'Gustavo';
      $AnoDeNascimento = 2009;
     

      $idade = 2026 - $AnoDeNascimento ;

      echo "Olá," .$nome. " você tem " .$idade. " anos de idade";

        ?>

      <br>
  
</body>
</html>


<h1>Questão_2</h1>

  <?php
$num1 = 6;
$num2 = 6;

$soma = $num1 + $num2;
$subtracao = $num1 - $num2;
$multiplicacao = $num1 * $num2;
$divisao = $num1 / $num2;

echo "Soma: $soma <br>";
echo "Subtração: $subtracao <br>";
echo "Multiplicação: $multiplicacao <br>";
echo "Divisão: $divisao";
?>

<h1>Questão_3</h1>

<?php
$idade = 20;

if ($idade < 18) {
    echo "Menor de idade";
} elseif ($idade >= 18 && $idade < 60) {
    echo "Adulto";
} else {
    echo "Idoso";
}
?>

<h1>Questão_4</h1>

<?php
$numero = 8;

if ($numero % 2 == 0) {
    echo "O número é par";
} else {
    echo "O número é ímpar";
}
?>

<h1>Questão_5</h1>

<?php
$alunos = ["Lenoln", "Rhyan", "Pedro", "Álvaro"];

foreach ($alunos as $aluno) {
    echo "Bem-vindo $aluno <br>";
}
?>

<h1>Qustão_6</h1>

<?php
$numeros = [5, 10, 15, 20, 25];

foreach ($numeros as $numero) {
    if ($numero > 10) {
        echo "$numero é maior que 10 <br>";
    }
}
?>

<h1>Questão_7</h1>

<?php
$livro = [
    "titulo" => "A Revolução dos Bichos",
    "autor" => "George Orwell",
    "anoPublicacao" => 1945
];

echo "Título: " . $livro["titulo"] . "<br>";
echo "Autor: " . $livro["autor"] . "<br>";
echo "Ano de publicação: " . $livro["anoPublicacao"];
?>


<h1>Questão_8</h1>

<?php
$produtos = [
    "Celular" => 1500,
    "Notebook" => 2500,
    "Fone de ouvido" => 100
];

$total = 0;

foreach ($produtos as $produto => $preco) {
    echo "$produto custa R$ $preco <br>";
    $total += $preco;
}

echo "Total dos produtos: R$ $total";
?>


<h1>Questão_9</h1>

<?php
function validarEmail($email) {
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email válido";
    } else {
        echo "Email inválido";
    }
}

$email = "teste@email.com";
validarEmail($email);
?>


<h1>Questão_10</h1>

<?php
$numeros = [1000, 2000, 3000, 4000];

$dobro = array_map(function($n) {
    return $n * 2;
}, $numeros);

print_r($dobro);
?>