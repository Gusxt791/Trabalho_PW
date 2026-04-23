<?php
$numeros = [1000, 2000, 3000, 4000];

$dobro = array_map(function($n) {
    return $n * 2;
}, $numeros);

print_r($dobro);
?>
