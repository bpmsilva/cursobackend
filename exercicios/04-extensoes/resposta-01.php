<?php
// Crie uma função que receba o nome de um arquivo
// e verifique se sua extensão pertence ao conjunto de extensões permitidas:

$permitidas = ['jpg', 'jpeg', 'png', 'webp'];

// Exemplos
// foto.jpg      : Permitida
// documento.pdf : Não permitida
// imagem.png    : Permitida

function verificarExtensao($nomeArquivo, $permitidas) {
    $parts = explode('.', $nomeArquivo);
    if (count($parts) < 2) {
        return false; // Arquivo sem extensão
    }
    $extensao = strtolower(end($parts)); // Obtém a última parte como extensão
    return in_array($extensao, $permitidas); 
}
