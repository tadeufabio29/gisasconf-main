<?php
session_start();
include('conexao.php');

header('Content-Type: application/json');

// Verifica se está logado
if (!isset($_SESSION['usuario_id'])) {
    echo json_encode([]);
    exit;
}

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($query) || strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

// Protege contra SQL Injection
$search_term = "%{$query}%";

// Busca produtos no banco
$sql = "SELECT 
            p.id,
            p.nome,
            p.descricao,
            p.preco,
            p.imagem,
            c.nome as categoria
        FROM produtos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        WHERE p.ativo = 1
        AND (
            p.nome LIKE ? 
            OR p.descricao LIKE ?
            OR c.nome LIKE ?
        )
        ORDER BY p.nome ASC
        LIMIT 10";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $search_term, $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

$produtos = [];
while ($row = $result->fetch_assoc()) {
    // Verifica se a imagem existe, senão usa placeholder
    $imagem = !empty($row['imagem']) ? $row['imagem'] : 'img/placeholder.jpg';
    
    $produtos[] = [
        'id' => $row['id'],
        'nome' => $row['nome'],
        'descricao' => $row['descricao'] ?? '',
        'preco' => $row['preco'],
        'imagem' => $imagem,
        'categoria' => $row['categoria'] ?? 'Sem categoria'
    ];
}

$stmt->close();
$conn->close();

echo json_encode($produtos);
?>