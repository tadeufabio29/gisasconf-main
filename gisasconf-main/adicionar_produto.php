<?php
session_start();

// Criar sacola se não existir
if (!isset($_SESSION['sacola'])) {
    $_SESSION['sacola'] = [];
}

// Recebe dados via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $nome = isset($_POST['nome']) ? $_POST['nome'] : '';
    $preco = isset($_POST['preco']) ? floatval($_POST['preco']) : 0;
    $imagem = isset($_POST['imagem']) ? $_POST['imagem'] : '';
    $categoria = isset($_POST['categoria']) ? $_POST['categoria'] : '';
    $obs = isset($_POST['obs']) ? $_POST['obs'] : '';

    if ($id > 0 && $nome && $preco > 0) {
        // Adiciona produto na sacola
        $_SESSION['sacola'][] = [
            'id' => $id,
            'nome' => $nome,
            'preco' => $preco,
            'imagem' => $imagem,
            'categoria' => $categoria,
            'obs' => $obs
        ];

        // Redireciona para sacola.php
        header("Location: sacola.php");
        exit;
    } else {
        // Se dados inválidos, volta pro cardápio
        header("Location: cardapio.php");
        exit;
    }
} else {
    // Se não for POST, redireciona pro cardápio
    header("Location: cardapio.php");
    exit;
}
?>