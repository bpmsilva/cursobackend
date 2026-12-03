<?php
// Valores para conexão com o banco de dados
const host     = 'localhost';
const dbname   = 'loja-informatica';
const username = 'root';
const password = '';

try {
    $pdo = new PDO('mysql:host=' . host . ';dbname=' . dbname, username, password);
    // PDO::ATTR_ERRMODE: Define o modo de erro do PDO.
    // PDO::ERRMODE_EXCEPTION: Lança exceções em caso de erro.
    // Esses valores são constantes definidas na classe PDO.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Executa o SELECT e retorna um objeto PDOStatement.
    $consulta = $pdo->query('SELECT produto_id, preco_unitario FROM vendas');

    // PDO::FETCH_ASSOC faz com que cada linha seja retornada como um array associativo.
    $vendas = $consulta->fetchAll(PDO::FETCH_ASSOC);

    echo '<pre>';
    foreach ($vendas as $venda) {
        echo "ID: " . $venda['produto_id'] . ", Preço Unitário: " . $venda['preco_unitario'] . "<br>";
    }
    echo '</pre>';

} catch (PDOException $e) {
    // die: Interrompe a execução do script e exibe uma mensagem de erro.
    die("Erro no banco de dados: " . $e->getMessage());
}

?>
