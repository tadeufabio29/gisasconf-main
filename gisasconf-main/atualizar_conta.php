<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: minha_conta.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$tipo = $_POST['tipo'] ?? '';

// ========================================
// ATUALIZAR INFORMAÇÕES PESSOAIS
// ========================================
if ($tipo === 'info_pessoais') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    
    // Validação básica
    if (empty($nome) || empty($email)) {
        $_SESSION['erro'] = "Nome e e-mail são obrigatórios.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Valida formato do e-mail
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['erro'] = "E-mail inválido.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Verifica se o e-mail já está em uso por outro usuário
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['erro'] = "Este e-mail já está cadastrado em outra conta.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Remove formatação do telefone (mantém apenas números)
    $telefone_limpo = preg_replace('/\D/', '', $telefone);
    
    // Atualiza informações
    $stmt = $conn->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nome, $email, $telefone_limpo, $usuario_id);
    
    if ($stmt->execute()) {
        // Atualiza o nome na sessão se necessário
        $_SESSION['usuario_nome'] = $nome;
        
        $_SESSION['sucesso'] = "Informações atualizadas com sucesso!";
    } else {
        $_SESSION['erro'] = "Erro ao atualizar informações. Tente novamente.";
    }
    
    header("Location: minha_conta.php");
    exit();
}

// ========================================
// ALTERAR SENHA
// ========================================
if ($tipo === 'alterar_senha') {
    $senha_atual = $_POST['senha_atual'] ?? '';
    $senha_nova = $_POST['senha_nova'] ?? '';
    $senha_confirma = $_POST['senha_confirma'] ?? '';
    
    // Validação básica
    if (empty($senha_atual) || empty($senha_nova) || empty($senha_confirma)) {
        $_SESSION['erro'] = "Todos os campos de senha são obrigatórios.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Valida tamanho mínimo da nova senha
    if (strlen($senha_nova) < 6) {
        $_SESSION['erro'] = "A nova senha deve ter no mínimo 6 caracteres.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Verifica se as senhas novas coincidem
    if ($senha_nova !== $senha_confirma) {
        $_SESSION['erro'] = "As senhas não coincidem.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Busca a senha atual do usuário no banco
    $stmt = $conn->prepare("SELECT senha FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    
    if (!$usuario) {
        $_SESSION['erro'] = "Usuário não encontrado.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Verifica se a senha atual está correta
    if (!password_verify($senha_atual, $usuario['senha'])) {
        $_SESSION['erro'] = "Senha atual incorreta.";
        header("Location: minha_conta.php");
        exit();
    }
    
    // Criptografa a nova senha
    $senha_hash = password_hash($senha_nova, PASSWORD_DEFAULT);
    
    // Atualiza a senha no banco
    $stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
    $stmt->bind_param("si", $senha_hash, $usuario_id);
    
    if ($stmt->execute()) {
        $_SESSION['sucesso'] = "Senha alterada com sucesso!";
    } else {
        $_SESSION['erro'] = "Erro ao alterar senha. Tente novamente.";
    }
    
    header("Location: minha_conta.php");
    exit();
}

// Se chegou aqui, tipo inválido
$_SESSION['erro'] = "Ação inválida.";
header("Location: minha_conta.php");
exit();
?>