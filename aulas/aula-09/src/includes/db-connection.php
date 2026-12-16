<?php

$env = parse_ini_file(
    __DIR__ . '/../.env', // Caminho absoluto do arquivo
    false,             // Ignora a divisão por seções
    INI_SCANNER_RAW    // Mantém os valores como strings
);

if ($env === false) {
    exit('Erro ao carregar as configurações do banco de dados.');
}

$server   = $env['DB_HOST'];
$db       = $env['DB_NAME'];
$username = $env['DB_USER'];
$password = $env['DB_PASSWORD'];

// TODO: adicionar suporte a diferentes portas e tipos de banco de dados

// O charset é definido como utf8mb4
$charset = 'utf8mb4';

// Opções para como o PDO deve funcionar
$options = [
    // Lança exceções em caso de erros
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    // Retorna os registros como arrays associativos por padrão
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // Solicita o uso de consultas preparadas nativas do banco
    PDO::ATTR_EMULATE_PREPARES => false,
];

// Cria a string de conexão (DSN)
$dsn = "mysql:host=$server;dbname=$db;charset=$charset";

// Cria o objeto PDO
$pdo = new PDO($dsn, $username, $password, $options);
