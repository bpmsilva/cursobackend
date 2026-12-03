<?php
session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<h1>Tela de Login</h1>
<?php if (isset($_GET['erro'])): ?>
    <p style="color: red;"><?php echo $_GET['erro']; ?></p>
<?php endif; ?>
<form action="account.php" method="POST">
    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
    <input name="usuario" placeholder="Usuário">
    <input type="password" name="senha" placeholder="Senha">
    <button>Entrar</button>
</form>
