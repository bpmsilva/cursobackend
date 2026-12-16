<?php
// Crie uma função que receba o nome de um arquivo
// e verifique se sua extensão pertence ao conjunto de extensões permitidas:

$permitidas = ['jpg', 'jpeg', 'png', 'webp'];

// Exemplos
// foto.jpg      : Permitida
// documento.pdf : Não permitida
// imagem.png    : Permitida

function verificarExtensao($nomeArquivo, $permitidas) {
    $extensao = pathinfo($nomeArquivo, PATHINFO_EXTENSION);
    return in_array($extensao, $permitidas);
}
