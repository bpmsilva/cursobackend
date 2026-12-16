<?php
// Remova duplicatas de um array de strings.

$categorias = [
    'Informática',
    'Eletrônicos',
    'Informática',
    'Livros',
    'Eletrônicos'
];

$valoresUnicos = [];
foreach ($categorias as $categoria) {
    if (!in_array($categoria, $valoresUnicos)) {
        // array_push($valoresUnicos, $categoria);
        $valoresUnicos[] = $categoria;
    }
}

var_dump($valoresUnicos);
