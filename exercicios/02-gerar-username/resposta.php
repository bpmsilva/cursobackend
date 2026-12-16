<?php
// Receba o nome completo de um usuário
// e gere um identificador utilizando o primeiro e o último nome,
// separados por um ponto e em letras minúsculas.

// Exemplo
// Entrada: Maria Oliveira Santos
// Saída: maria.santos

$fullName = "Bernardo Peters Menezes Silva";
$names = explode(' ', $fullName);

// Solução 1
$last_idx = count($names) - 1;
$username = $names[0] . '.' . $names[$last_idx];

// Solução 2
$username = $names[0] . '.' . end($names);

echo strtolower($username);
