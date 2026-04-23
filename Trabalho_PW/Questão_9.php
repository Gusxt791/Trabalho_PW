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


