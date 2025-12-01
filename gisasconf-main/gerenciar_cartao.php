<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

// ========================================
// ADICIONAR CARTÃO
// ========================================
if ($acao === 'adicionar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_cartao = str_replace(' ', '', $_POST['numero_cartao'] ?? '');
    $nome_titular = strtoupper(trim($_POST['nome_titular'] ?? ''));
    $validade = $_POST['validade'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $bandeira = $_POST['bandeira'] ?? '';
    $principal = isset($_POST['principal']) ? 1 : 0;
    
    // Validação
    if (strlen($numero_cartao) < 13 || empty($nome_titular) || strlen($validade) < 5 || strlen($cvv) < 3 || empty($bandeira)) {
        $_SESSION['erro'] = "Preencha todos os campos corretamente.";
        header("Location: pagamentos.php");
        exit();
    }
    
    // Mascara o número do cartão (mostra só os 4 últimos dígitos)
    $ultimos_digitos = substr($numero_cartao, -4);
    $numero_mascarado = '**** **** **** ' . $ultimos_digitos;
    
    // Se marcar como principal, remove principal de outros cartões
    if ($principal == 1) {
        $stmt = $conn->prepare("UPDATE cartoes SET principal = 0 WHERE usuario_id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
    }
    
    // Insere o cartão
    $stmt = $conn->prepare("
        INSERT INTO cartoes 
        (usuario_id, numero_mascarado, nome_titular, validade, bandeira, principal) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param("issssi", $usuario_id, $numero_mascarado, $nome_titular, $validade, $bandeira, $principal);
    
    if ($stmt->execute()) {
        $_SESSION['sucesso'] = "Cartão adicionado com sucesso!";
    } else {
        $_SESSION['erro'] = "Erro ao adicionar cartão.";
    }
    
    header("Location: pagamentos.php");
    exit();
}

// ========================================
// TORNAR PRINCIPAL
// ========================================
if ($acao === 'principal' && isset($_GET['id'])) {
    $cartao_id = intval($_GET['id']);
    
    // Verifica se o cartão pertence ao usuário
    $stmt = $conn->prepare("SELECT id FROM cartoes WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $cartao_id, $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Remove principal de todos
        $stmt = $conn->prepare("UPDATE cartoes SET principal = 0 WHERE usuario_id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        
        // Define este como principal
        $stmt = $conn->prepare("UPDATE cartoes SET principal = 1 WHERE id = ?");
        $stmt->bind_param("i", $cartao_id);
        
        if ($stmt->execute()) {
            $_SESSION['sucesso'] = "Cartão definido como principal!";
        } else {
            $_SESSION['erro'] = "Erro ao atualizar cartão.";
        }
    } else {
        $_SESSION['erro'] = "Cartão não encontrado.";
    }
    
    header("Location: pagamentos.php");
    exit();
}

// ========================================
// REMOVER CARTÃO
// ========================================
if ($acao === 'remover' && isset($_GET['id'])) {
    $cartao_id = intval($_GET['id']);
    
    // Verifica se o cartão pertence ao usuário
    $stmt = $conn->prepare("SELECT principal FROM cartoes WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $cartao_id, $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cartao = $result->fetch_assoc();
    
    if ($cartao) {
        $era_principal = $cartao['principal'];
        
        // Remove o cartão
        $stmt = $conn->prepare("DELETE FROM cartoes WHERE id = ?");
        $stmt->bind_param("i", $cartao_id);
        
        if ($stmt->execute()) {
            // Se era principal, define outro como principal
            if ($era_principal == 1) {
                $stmt = $conn->prepare("
                    UPDATE cartoes 
                    SET principal = 1 
                    WHERE usuario_id = ? 
                    ORDER BY id DESC 
                    LIMIT 1
                ");
                $stmt->bind_param("i", $usuario_id);
                $stmt->execute();
            }
            
            $_SESSION['sucesso'] = "Cartão removido com sucesso!";
        } else {
            $_SESSION['erro'] = "Erro ao remover cartão.";
        }
    } else {
        $_SESSION['erro'] = "Cartão não encontrado.";
    }
    
    header("Location: pagamentos.php");
    exit();
}

// Se chegou aqui, ação inválida
$_SESSION['erro'] = "Ação inválida.";
header("Location: pagamentos.php");
exit();
?>