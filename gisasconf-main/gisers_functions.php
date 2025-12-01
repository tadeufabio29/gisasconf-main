<?php
/**
 * SISTEMA GISERS - FUNÇÕES DE PONTUAÇÃO
 * Inclua este arquivo em qualquer página que precise usar o sistema de pontos
 */

// ========================================
// ADICIONAR PONTOS APÓS PEDIDO
// ========================================
function gisers_adicionar_pontos($conn, $usuario_id, $pedido_id, $valor_pedido) {
    // Busca a configuração de pontos por real
    $config = $conn->query("SELECT valor FROM gisers_config WHERE chave = 'pontos_por_real'")->fetch_assoc();
    $pontos_por_real = intval($config['valor']);
    
    // Calcula pontos ganhos (ex: R$ 25,00 = 250 pontos se pontos_por_real = 10)
    $pontos_ganhos = floor($valor_pedido * $pontos_por_real);
    
    // Atualiza pontos do usuário
    $conn->query("
        UPDATE gisers_pontos 
        SET pontos_totais = pontos_totais + $pontos_ganhos,
            pontos_disponiveis = pontos_disponiveis + $pontos_ganhos
        WHERE usuario_id = $usuario_id
    ");
    
    // Atualiza nível do usuário
    gisers_atualizar_nivel($conn, $usuario_id);
    
    // Registra no histórico
    $conn->query("
        INSERT INTO gisers_historico (usuario_id, pedido_id, tipo, pontos, descricao)
        VALUES ($usuario_id, $pedido_id, 'ganho', $pontos_ganhos, 'Pontos ganhos pela compra #$pedido_id')
    ");
    
    // Atualiza o pedido com os pontos ganhos
    $conn->query("UPDATE pedidos SET pontos_ganhos = $pontos_ganhos WHERE id = $pedido_id");
    
    return $pontos_ganhos;
}

// ========================================
// ATUALIZAR NÍVEL DO USUÁRIO
// ========================================
function gisers_atualizar_nivel($conn, $usuario_id) {
    // Busca pontos do usuário
    $user = $conn->query("SELECT pontos_totais FROM gisers_pontos WHERE usuario_id = $usuario_id")->fetch_assoc();
    $pontos = $user['pontos_totais'];
    
    // Busca configurações de níveis
    $bronze = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'bronze_minimo'")->fetch_assoc()['valor']);
    $prata = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'prata_minimo'")->fetch_assoc()['valor']);
    $ouro = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'ouro_minimo'")->fetch_assoc()['valor']);
    $platina = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'platina_minimo'")->fetch_assoc()['valor']);
    
    // Define o nível
    $nivel = 'Bronze';
    if ($pontos >= $platina) $nivel = 'Platina';
    elseif ($pontos >= $ouro) $nivel = 'Ouro';
    elseif ($pontos >= $prata) $nivel = 'Prata';
    
    // Atualiza o nível
    $conn->query("UPDATE gisers_pontos SET nivel = '$nivel' WHERE usuario_id = $usuario_id");
    
    return $nivel;
}

// ========================================
// RESGATAR RECOMPENSA
// ========================================
function gisers_resgatar($conn, $usuario_id, $recompensa_id) {
    // Busca a recompensa
    $recompensa = $conn->query("SELECT * FROM gisers_recompensas WHERE id = $recompensa_id AND status = 'ativo'")->fetch_assoc();
    
    if (!$recompensa) {
        return ['sucesso' => false, 'mensagem' => 'Recompensa não encontrada ou inativa.'];
    }
    
    // Busca pontos do usuário
    $user = $conn->query("SELECT pontos_disponiveis FROM gisers_pontos WHERE usuario_id = $usuario_id")->fetch_assoc();
    
    if ($user['pontos_disponiveis'] < $recompensa['pontos_necessarios']) {
        return ['sucesso' => false, 'mensagem' => 'Pontos insuficientes.'];
    }
    
    // Gera código único de resgate
    $codigo = 'GISERS' . strtoupper(substr(md5(uniqid()), 0, 8));
    
    // Define data de expiração (30 dias)
    $data_expiracao = date('Y-m-d H:i:s', strtotime('+30 days'));
    
    // Registra o resgate
    $stmt = $conn->prepare("
        INSERT INTO gisers_resgates 
        (usuario_id, recompensa_id, pontos_gastos, codigo_resgate, data_expiracao)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("iiiss", $usuario_id, $recompensa_id, $recompensa['pontos_necessarios'], $codigo, $data_expiracao);
    $stmt->execute();
    
    // Deduz os pontos
    $conn->query("
        UPDATE gisers_pontos 
        SET pontos_disponiveis = pontos_disponiveis - {$recompensa['pontos_necessarios']},
            pontos_usados = pontos_usados + {$recompensa['pontos_necessarios']}
        WHERE usuario_id = $usuario_id
    ");
    
    // Registra no histórico
    $conn->query("
        INSERT INTO gisers_historico (usuario_id, tipo, pontos, descricao)
        VALUES ($usuario_id, 'resgate', -{$recompensa['pontos_necessarios']}, 'Resgate: {$recompensa['nome']}')
    ");
    
    return [
        'sucesso' => true, 
        'mensagem' => 'Resgate realizado com sucesso!',
        'codigo' => $codigo,
        'recompensa' => $recompensa
    ];
}

// ========================================
// USAR CÓDIGO DE RESGATE NO PEDIDO
// ========================================
function gisers_usar_codigo($conn, $codigo, $pedido_id) {
    // Busca o resgate
    $resgate = $conn->query("
        SELECT r.*, re.tipo, re.valor_desconto, re.percentual_desconto
        FROM gisers_resgates r
        INNER JOIN gisers_recompensas re ON r.recompensa_id = re.id
        WHERE r.codigo_resgate = '$codigo' 
        AND r.status = 'pendente'
        AND (r.data_expiracao IS NULL OR r.data_expiracao > NOW())
    ")->fetch_assoc();
    
    if (!$resgate) {
        return ['sucesso' => false, 'mensagem' => 'Código inválido ou expirado.'];
    }
    
    // Marca como usado
    $conn->query("
        UPDATE gisers_resgates 
        SET status = 'usado', 
            usado_em_pedido = $pedido_id,
            usado_em = NOW()
        WHERE codigo_resgate = '$codigo'
    ");
    
    // Atualiza pedido com o código usado
    $conn->query("UPDATE pedidos SET codigo_resgate = '$codigo' WHERE id = $pedido_id");
    
    return [
        'sucesso' => true,
        'tipo' => $resgate['tipo'],
        'valor_desconto' => $resgate['valor_desconto'],
        'percentual_desconto' => $resgate['percentual_desconto']
    ];
}

// ========================================
// BUSCAR PONTOS DO USUÁRIO
// ========================================
function gisers_get_pontos($conn, $usuario_id) {
    $result = $conn->query("SELECT * FROM gisers_pontos WHERE usuario_id = $usuario_id");
    
    if ($result->num_rows === 0) {
        // Cria registro se não existir
        $conn->query("
            INSERT INTO gisers_pontos (usuario_id, pontos_totais, pontos_disponiveis, pontos_usados, nivel)
            VALUES ($usuario_id, 0, 0, 0, 'Bronze')
        ");
        return [
            'pontos_totais' => 0,
            'pontos_disponiveis' => 0,
            'pontos_usados' => 0,
            'nivel' => 'Bronze'
        ];
    }
    
    return $result->fetch_assoc();
}

// ========================================
// BUSCAR RECOMPENSAS DISPONÍVEIS
// ========================================
function gisers_get_recompensas($conn, $usuario_id = null) {
    $pontos_usuario = 0;
    
    if ($usuario_id) {
        $user = gisers_get_pontos($conn, $usuario_id);
        $pontos_usuario = $user['pontos_disponiveis'];
    }
    
    $result = $conn->query("
        SELECT *,
        IF($pontos_usuario >= pontos_necessarios, 1, 0) as pode_resgatar
        FROM gisers_recompensas 
        WHERE status = 'ativo'
        ORDER BY pontos_necessarios ASC
    ");
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ========================================
// BUSCAR HISTÓRICO DO USUÁRIO
// ========================================
function gisers_get_historico($conn, $usuario_id, $limite = 10) {
    $result = $conn->query("
        SELECT * FROM gisers_historico 
        WHERE usuario_id = $usuario_id 
        ORDER BY criado_em DESC 
        LIMIT $limite
    ");
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ========================================
// BUSCAR RESGATES DO USUÁRIO
// ========================================
function gisers_get_resgates($conn, $usuario_id) {
    $result = $conn->query("
        SELECT r.*, re.nome, re.descricao, re.tipo
        FROM gisers_resgates r
        INNER JOIN gisers_recompensas re ON r.recompensa_id = re.id
        WHERE r.usuario_id = $usuario_id
        AND r.status = 'pendente'
        AND (r.data_expiracao IS NULL OR r.data_expiracao > NOW())
        ORDER BY r.criado_em DESC
    ");
    
    return $result->fetch_all(MYSQLI_ASSOC);
}

// ========================================
// CALCULAR PONTOS PARA PRÓXIMO NÍVEL
// ========================================
function gisers_pontos_proximo_nivel($conn, $usuario_id) {
    $user = gisers_get_pontos($conn, $usuario_id);
    $nivel_atual = $user['nivel'];
    $pontos_atuais = $user['pontos_totais'];
    
    // Busca configurações
    $prata = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'prata_minimo'")->fetch_assoc()['valor']);
    $ouro = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'ouro_minimo'")->fetch_assoc()['valor']);
    $platina = intval($conn->query("SELECT valor FROM gisers_config WHERE chave = 'platina_minimo'")->fetch_assoc()['valor']);
    
    switch ($nivel_atual) {
        case 'Bronze':
            return ['proximo_nivel' => 'Prata', 'pontos_faltam' => max(0, $prata - $pontos_atuais)];
        case 'Prata':
            return ['proximo_nivel' => 'Ouro', 'pontos_faltam' => max(0, $ouro - $pontos_atuais)];
        case 'Ouro':
            return ['proximo_nivel' => 'Platina', 'pontos_faltam' => max(0, $platina - $pontos_atuais)];
        case 'Platina':
            return ['proximo_nivel' => 'Máximo', 'pontos_faltam' => 0];
    }
}
?>