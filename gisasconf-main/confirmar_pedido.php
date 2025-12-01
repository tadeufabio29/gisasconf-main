<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

// Verifica se a sacola está vazia
if (empty($_SESSION['sacola'])) {
    header("Location: sacola.php");
    exit();
}

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: finalizar_pedido.php");
    exit();
}

// ========================================
// COLETA DOS DADOS DO FORMULÁRIO
// ========================================
$usuario_id = $_SESSION['usuario_id'];
$metodo_pagamento = $_POST['metodo_pagamento'] ?? '';
$total = floatval($_POST['total'] ?? 0);

// Validação básica
if (empty($metodo_pagamento) || $total <= 0) {
    $_SESSION['erro'] = "Erro: Dados de pagamento inválidos.";
    header("Location: finalizar_pedido.php");
    exit();
}

// ========================================
// PROCESSA DADOS ESPECÍFICOS DO PAGAMENTO
// ========================================
$dados_pagamento = [];
$metodo_exibicao = ''; // Variável para exibição no banco

switch ($metodo_pagamento) {
    case 'pix':
        $metodo_exibicao = 'PIX';
        $dados_pagamento = [
            'metodo' => 'PIX',
            'detalhes' => 'Aguardando pagamento via PIX'
        ];
        break;
        
    case 'credito':
        // Valida campos do cartão de crédito
        $numero_cartao = $_POST['numero_cartao'] ?? '';
        $nome_cartao = $_POST['nome_cartao'] ?? '';
        $validade = $_POST['validade'] ?? '';
        $cvv = $_POST['cvv'] ?? '';
        $parcelas = intval($_POST['parcelas'] ?? 1);
        
        // Remove espaços do número do cartão
        $numero_cartao_limpo = str_replace(' ', '', $numero_cartao);
        
        if (strlen($numero_cartao_limpo) < 13 || empty($nome_cartao) || strlen($validade) < 5 || strlen($cvv) < 3) {
            $_SESSION['erro'] = "Erro: Preencha todos os dados do cartão de crédito.";
            header("Location: finalizar_pedido.php");
            exit();
        }
        
        // Mascara o número do cartão (mostra só os 4 últimos dígitos)
        $ultimos_digitos = substr($numero_cartao_limpo, -4);
        $numero_mascarado = '**** **** **** ' . $ultimos_digitos;
        
        $metodo_exibicao = 'Cartão de Crédito';
        $dados_pagamento = [
            'metodo' => 'Cartão de Crédito',
            'numero_cartao' => $numero_mascarado,
            'nome_titular' => strtoupper($nome_cartao),
            'validade' => $validade,
            'parcelas' => $parcelas,
            'detalhes' => "Cartão de Crédito ({$parcelas}x)"
        ];
        break;
        
    case 'debito':
        // Valida campos do cartão de débito
        $numero_cartao = $_POST['numero_cartao_debito'] ?? '';
        $nome_cartao = $_POST['nome_cartao_debito'] ?? '';
        $validade = $_POST['validade_debito'] ?? '';
        $cvv = $_POST['cvv_debito'] ?? '';
        
        // Remove espaços do número do cartão
        $numero_cartao_limpo = str_replace(' ', '', $numero_cartao);
        
        if (strlen($numero_cartao_limpo) < 13 || empty($nome_cartao) || strlen($validade) < 5 || strlen($cvv) < 3) {
            $_SESSION['erro'] = "Erro: Preencha todos os dados do cartão de débito.";
            header("Location: finalizar_pedido.php");
            exit();
        }
        
        // Mascara o número do cartão
        $ultimos_digitos = substr($numero_cartao_limpo, -4);
        $numero_mascarado = '**** **** **** ' . $ultimos_digitos;
        
        $metodo_exibicao = 'Cartão de Débito';
        $dados_pagamento = [
            'metodo' => 'Cartão de Débito',
            'numero_cartao' => $numero_mascarado,
            'nome_titular' => strtoupper($nome_cartao),
            'validade' => $validade,
            'detalhes' => 'Cartão de Débito'
        ];
        break;
        
    case 'dinheiro':
        $troco = $_POST['troco'] ?? 'nao';
        $valor_troco = '';
        
        $metodo_exibicao = 'Dinheiro';
        
        if ($troco === 'sim') {
            $valor_troco = $_POST['valor_troco'] ?? '';
            if (empty($valor_troco)) {
                $_SESSION['erro'] = "Erro: Informe o valor para o troco.";
                header("Location: finalizar_pedido.php");
                exit();
            }
            $dados_pagamento = [
                'metodo' => 'Dinheiro',
                'troco_para' => $valor_troco,
                'detalhes' => "Dinheiro - Troco para {$valor_troco}"
            ];
        } else {
            $dados_pagamento = [
                'metodo' => 'Dinheiro',
                'troco_para' => 'Não precisa',
                'detalhes' => 'Dinheiro - Não precisa de troco'
            ];
        }
        break;
        
    default:
        $_SESSION['erro'] = "Erro: Método de pagamento inválido.";
        header("Location: finalizar_pedido.php");
        exit();
}

// ========================================
// INICIA TRANSAÇÃO NO BANCO DE DADOS
// ========================================
$conn->begin_transaction();

try {
    // 1. Insere o pedido na tabela pedidos
    $detalhes_json = json_encode($dados_pagamento, JSON_UNESCAPED_UNICODE);
    
    $stmt = $conn->prepare("
        INSERT INTO pedidos 
        (usuario_id, total, metodo_pagamento, detalhes_pagamento, status) 
        VALUES (?, ?, ?, ?, 'Pendente')
    ");
    
    $stmt->bind_param("idss", $usuario_id, $total, $metodo_exibicao, $detalhes_json);
    
    if (!$stmt->execute()) {
        throw new Exception("Erro ao inserir pedido: " . $stmt->error);
    }
    
    // Pega o ID do pedido inserido
    $pedido_id = $conn->insert_id;
    
    if (!$pedido_id || $pedido_id <= 0) {
        throw new Exception("Erro: ID do pedido não foi gerado corretamente.");
    }
    
    // 2. Insere os itens do pedido na tabela pedidos_itens (usando 'obs' não 'observacao')
    $stmt_item = $conn->prepare("
        INSERT INTO pedidos_itens 
        (pedido_id, produto_id, nome, preco, imagem, obs) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($_SESSION['sacola'] as $item) {
        $produto_id = $item['id'] ?? 0;
        $nome = $item['nome'];
        $preco = $item['preco'];
        $imagem = $item['imagem'] ?? '';
        $obs = $item['obs'] ?? '';
        
        $stmt_item->bind_param("iisdss", $pedido_id, $produto_id, $nome, $preco, $imagem, $obs);
        
        if (!$stmt_item->execute()) {
            throw new Exception("Erro ao adicionar item ao pedido: " . $stmt_item->error);
        }
    }
    
    // 3. Se for PIX, gera um código
    if ($metodo_pagamento === 'pix') {
        // Gera código PIX simples (você pode integrar com API depois)
        $codigo_pix = 'PIX' . str_pad($pedido_id, 8, '0', STR_PAD_LEFT);
        
        // Atualiza o pedido com código PIX
        $stmt_pix = $conn->prepare("UPDATE pedidos SET codigo_pix = ? WHERE id = ?");
        $stmt_pix->bind_param("si", $codigo_pix, $pedido_id);
        $stmt_pix->execute();
    }
    
    // Confirma a transação
    $conn->commit();
    
    // ========================================
    // ADICIONA PONTOS GISERS
    // ========================================
    include_once('gisers_functions.php');
    $pontos_ganhos = gisers_adicionar_pontos($conn, $usuario_id, $pedido_id, $total);
    
    // ========================================
    // LIMPA A SACOLA E REDIRECIONA
    // ========================================
    
    // Limpa a sacola
    unset($_SESSION['sacola']);
    
    // Remove possíveis erros anteriores
    unset($_SESSION['erro']);
    
    // Redireciona para página de sucesso
    header("Location: pedido_confirmado.php?pedido_id=" . $pedido_id);
    exit();
    
} catch (Exception $e) {
    // Desfaz a transação em caso de erro
    $conn->rollback();
    
    // Registra o erro na sessão
    $_SESSION['erro'] = "Erro ao processar pedido: " . $e->getMessage();
    
    // Redireciona de volta para finalizar pedido
    header("Location: finalizar_pedido.php");
    exit();
}
?>