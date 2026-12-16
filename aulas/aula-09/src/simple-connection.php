<?php

// Lê o arquivo .env e retorna um array associativo
$env = parse_ini_file(
    __DIR__ . '/.env', // Caminho absoluto do arquivo
    false,             // Ignora a divisão por seções
    INI_SCANNER_RAW    // Mantém os valores como strings
);

// Recupera as configurações
$host     = $env['DB_HOST'];
$dbname   = $env['DB_NAME'];
$username = $env['DB_USER'];
$password = $env['DB_PASSWORD'];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexão realizada com sucesso!<br>";

    $sql = "SELECT * FROM funcionarios";
    $result = $pdo->query($sql); // Há a possibilidade de usar prepare()?

    // Solução 01
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $row['id'] . "<br>";
        echo "Nome: " . $row['nome'] . "<br>";   // E quanto aos risco de caracteres especiais?
        echo "Email: " . $row['email'] . "<br>";
        echo "<hr>";
    }

    // Solução 02
    $result = $pdo->query($sql);
    foreach ($result as $row) {
        echo "ID: " . $row['id'] . "<br>";
        echo "Nome: " . $row['nome'] . "<br>";
        echo "Email: " . $row['email'] . "<br>";
        echo "<hr>";
    }

} catch (PDOException $e) {
    exit("Erro ao acessar o banco de dados.");
}
