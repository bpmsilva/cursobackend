<?php
session_start();
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    echo $_GET['conta'] . ' recebeu ' . $_GET['valor'] . ' reais.';
} else {
    echo 'Acesso negado. Por favor, faça login.';
}
