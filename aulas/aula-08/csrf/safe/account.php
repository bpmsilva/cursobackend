<?php
session_start();

function redirectToLogin($errorMessage) {
    header('Location: login.php?erro=' . urlencode($errorMessage));
    exit;
}

if (!isset($_SESSION['logado']) || $_SESSION['logado'] === false) {
    $tokenDaSessao = $_SESSION['csrf_token'] ?? null;
    $tokenDoFormulario = $_POST['csrf_token'] ?? null;

    if (!is_string($tokenDaSessao) || !is_string($tokenDoFormulario)
        || !hash_equals($tokenDaSessao, $tokenDoFormulario)) {
        http_response_code(403);
        exit('Login recusado. Token de segurança ausente ou inválido.');
    }

    if (isset($_POST['usuario']) && isset($_POST['senha'])) {
        if ($_POST['usuario'] === 'aluno' && $_POST['senha'] === 'aluno') {
            $_SESSION['logado'] = true;
        } else {
            redirectToLogin('Usuário ou senha incorretos.');
        }
    } else {
        redirectToLogin('Unknown error');
    }
}

?>
<h1>Transferência</h1>
<form action="transfer.php" method="get">
    <input name="conta" placeholder="Conta">
    <input name="valor" placeholder="Valor">
    <button>Transferir</button>
</form>
