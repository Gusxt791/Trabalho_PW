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
