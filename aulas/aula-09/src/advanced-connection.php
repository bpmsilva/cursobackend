<?php

try {
    require __DIR__ . '/includes/db-connection.php';

    $funcionarios = $pdo->query('SELECT * FROM funcionarios');

    foreach ($funcionarios as $funcionario) {
        echo $funcionario['nome'] . '<br>';
    }

} catch (PDOException $e) {
    echo "Erro ao acessar o banco de dados: " . $e->getMessage();
}