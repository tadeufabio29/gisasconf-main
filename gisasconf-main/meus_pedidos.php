<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Buscar pedidos do usuário COM JOIN para pegar o nome
$query = "
    SELECT 
        p.*,
        u.nome AS usuario_nome,
        u.email AS usuario_email
    FROM pedidos p
    INNER JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.usuario_id = $usuario_id
    ORDER BY p.id DESC
";
$result = $conn->query($query);

// Verifica se houve erro na query
if (!$result) {
    die("Erro ao buscar pedidos: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Meus Pedidos</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="meus_pedidos.css?v=<?php echo time(); ?>">
</head>
<body>

    <!-- Cabeçalho -->
    <div class="page-header">
        <div class="header-content">
            <a href="index.php" class="back-button" aria-label="Voltar">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="page-title">Meus Pedidos</h2>
        </div>
    </div>

    <div class="container">
        <?php 
        if ($result->num_rows === 0) {
            echo '<div class="empty-message">';
            echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">';
            echo '<circle cx="9" cy="21" r="1"></circle>';
            echo '<circle cx="20" cy="21" r="1"></circle>';
            echo '<path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>';
            echo '</svg>';
            echo '<p>Você ainda não fez nenhum pedido.</p>';
            echo '</div>';
        }

        while($pedido = $result->fetch_assoc()) { 
            // Busca os itens do pedido
            $pedido_id = $pedido['id'];
            $itens_result = $conn->query("SELECT * FROM pedidos_itens WHERE pedido_id = $pedido_id");
            
            // Define classe do status
            $status_class = strtolower(str_replace(' ', '-', $pedido['status']));
        ?>
        
        <div class="pedido">
            <div class="pedido-header">
                <span class="pedido-numero">Pedido #<?php echo $pedido['id']; ?></span>
                <span class="status <?php echo $status_class; ?>"><?php echo $pedido['status']; ?></span>
            </div>
            
            <div class="pedido-info">
                <div class="info-item">
                    <span class="info-label">👤 Cliente:</span>
                    <span class="info-value usuario-nome"><?php echo htmlspecialchars($pedido['usuario_nome']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">📧 E-mail:</span>
                    <span class="info-value"><?php echo htmlspecialchars($pedido['usuario_email']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">💰 Total:</span>
                    <span class="info-value total">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">💳 Pagamento:</span>
                    <span class="info-value"><?php echo htmlspecialchars($pedido['metodo_pagamento']); ?></span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">📅 Data:</span>
                    <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?></span>
                </div>
            </div>
            
            <?php if ($itens_result && $itens_result->num_rows > 0) { ?>
            <div class="pedido-itens">
                <h4>📦 Itens do Pedido:</h4>
                <div class="item-lista">
                    <?php while($item = $itens_result->fetch_assoc()) { ?>
                    <div class="item">
                        <div class="item-info">
                            <span class="item-nome"><?php echo htmlspecialchars($item['nome']); ?></span>
                            <?php if (!empty($item['obs'])) { ?>
                                <span class="item-obs">💬 <?php echo htmlspecialchars($item['obs']); ?></span>
                            <?php } ?>
                        </div>
                        <span class="item-preco">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
        
        <?php } ?>
    </div>

    <!-- Menu de Navegação Fixo -->
    <footer>
        <nav class="mobile-nav">
            <ul class="menu">
                <li>
                    <a href="index.php">
                        <img src="img/assets/home_icon.svg" alt="Início" />
                        Início
                    </a>
                </li>
                <li>
                    <a href="cardapio.php">
                        <img src="img/assets/menu_icon.svg" alt="Cardápio" />
                        Cardápio
                    </a>
                </li>
                <li>
                    <a href="#">
                        <img src="img/assets/gisers_icon.svg" alt="Gisers" />
                        Gisers
                    </a>
                </li>
                <li>
                    <a href="sacola.php">
                        <img src="img/assets/bag_icon.svg" alt="Sacola" />
                        Sacola
                    </a>
                </li>
            </ul>
        </nav>
    </footer>

    <script>
        // Funções de acessibilidade
        let tamanhoAtual = 100;

        function aumentarFonte() {
            if (tamanhoAtual < 150) {
                tamanhoAtual += 10;
                document.body.style.fontSize = tamanhoAtual + "%";
                localStorage.setItem('fontSize', tamanhoAtual);
            }
        }

        function diminuirFonte() {
            if (tamanhoAtual > 70) {
                tamanhoAtual -= 10;
                document.body.style.fontSize = tamanhoAtual + "%";
                localStorage.setItem('fontSize', tamanhoAtual);
            }
        }

        function toggleContraste() {
            document.body.classList.toggle("contraste");
            
            if (document.body.classList.contains("contraste")) {
                localStorage.setItem('contraste', 'ativo');
            } else {
                localStorage.removeItem('contraste');
            }
        }

        // Restaura preferências ao carregar
        window.addEventListener('DOMContentLoaded', () => {
            const fonteSalva = localStorage.getItem('fontSize');
            if (fonteSalva) {
                tamanhoAtual = parseInt(fonteSalva);
                document.body.style.fontSize = tamanhoAtual + "%";
            }
            
            if (localStorage.getItem('contraste') === 'ativo') {
                document.body.classList.add("contraste");
            }
        });
    </script>

</body>
</html>