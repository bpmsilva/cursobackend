<h1>Tela de Login</h1>
<?php if (isset($_GET['erro'])): ?>
    <p style="color: red;"><?php echo $_GET['erro']; ?></p>
<?php endif; ?>
<form action="account.php" method="POST">
    <input name="usuario" placeholder="Usuário">
    <input type="password" name="senha" placeholder="Senha">
    <button>Entrar</button>
</form>
