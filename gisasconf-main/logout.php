<?php
session_start();

// Destroi todas as variáveis de sessão
$_SESSION = array();

// Destroi o cookie de sessão
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// Destroi a sessão
session_destroy();

// Redireciona para login.php
header("Location: login.php");
exit();
?>