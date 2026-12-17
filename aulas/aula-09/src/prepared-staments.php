<?php

require __DIR__ . '/includes/db-connection.php';

function simplePreparedStatement(PDO $pdo, int $id) {
    $sql = "SELECT * FROM funcionarios WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Associa o parâmetro :id à $id, especificando que seu tipo é inteiro
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    // Executa a consulta
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function simplerPreparedStatement(PDO $pdo, int $id) {
    $sql = "SELECT * FROM funcionarios WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    // Executa a consulta, passando o valor do parâmetro :id diretamente
    $stmt->execute(['id' => $id]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function positionalPreparedStatement(PDO $pdo, int $id) {
    // Define a consulta SQL com um marcador posicional (?)
    $sql = "SELECT * FROM funcionarios WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function printFuncionario($funcionario) {
    
    if ($funcionario === false) {
        echo "Funcionário não encontrado.<br>";
        return;
    }

    $nome = $funcionario['nome'];
    $sobrenome = $funcionario['sobrenome'];
    $email = $funcionario['email'];

    echo "Funcionário $nome $sobrenome tem e-mail $email" . "<br>";
}

printFuncionario(simplePreparedStatement($pdo, 1));
printFuncionario(simplerPreparedStatement($pdo, 1));
printFuncionario(positionalPreparedStatement($pdo, 1));
