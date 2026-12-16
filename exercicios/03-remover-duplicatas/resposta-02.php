<?php
// Remova duplicatas de um array de strings.

$categorias = [
    'Informática',
    'Eletrônicos',
    'Informática',
    'Livros',
    'Eletrônicos'
];

$valoresUnicos = array_unique($categorias);
var_dump($valoresUnicos);
