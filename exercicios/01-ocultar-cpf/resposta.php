<?php
// Receba um CPF e substitua os seis primeiros dígitos por asteriscos.
// Exemplo: 123.456.789-00 => ***.***.789-00

$cpf = "123.456.789-00";

$sub = substr($cpf, 8);

echo "***.***." . $sub;

