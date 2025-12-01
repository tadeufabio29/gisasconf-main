<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$pedido_id = $_GET['pedido_id'] ?? 0;

if ($pedido_id <= 0) {
    header("Location: index.php");
    exit();
}

// Busca informações do pedido
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $pedido_id, $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();
$pedido = $result->fetch_assoc();

if (!$pedido) {
    header("Location: index.php");
    exit();
}

// Busca os itens do pedido
$stmt_itens = $conn->prepare("SELECT * FROM pedidos_itens WHERE pedido_id = ?");
$stmt_itens->bind_param("i", $pedido_id);
$stmt_itens->execute();
$result_itens = $stmt_itens->get_result();
$itens = $result_itens->fetch_all(MYSQLI_ASSOC);

// Decodifica detalhes do pagamento
$detalhes_pagamento = json_decode($pedido['detalhes_pagamento'], true);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gisas | Pedido Confirmado</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="pedido_confirmado.css?v=<?php echo time(); ?>">
</head>

<body>
    <!-- Barra de Acessibilidade -->
    <div class="acessibilidade">
        <button onclick="aumentarFonte()" aria-label="Aumentar Fonte">A+</button>
        <button onclick="diminuirFonte()" aria-label="Diminuir Fonte">A-</button>
        <button onclick="toggleContraste()" aria-label="Alternar Contraste">Contraste</button>
    </div>
    
    <header>
        <!-- Banner Principal -->
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png" />
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png" />
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy" />
        </picture>
    </header>

    <main class="container">
        <!-- Animação de Sucesso -->
        <div class="success-animation">
            <div class="checkmark-circle">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark-circle-path" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>
            <h1 class="success-title">Pedido Confirmado!</h1>
            <p class="success-subtitle">Seu pedido foi realizado com sucesso</p>
        </div>

        <!-- Informações do Pedido -->
        <section class="order-info-card">
            <div class="order-header">
                <div class="order-number">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <div>
                        <span class="label">Número do Pedido</span>
                        <strong>#<?php echo str_pad($pedido['id'], 6, '0', STR_PAD_LEFT); ?></strong>
                    </div>
                </div>
                
                <div class="order-status status-<?php echo strtolower($pedido['status']); ?>">
                    <?php echo $pedido['status']; ?>
                </div>
            </div>

            <div class="order-details">
                <div class="detail-row">
                    <span class="detail-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        Data do Pedido
                    </span>
                    <span class="detail-value"><?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?></span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                            <line x1="1" y1="10" x2="23" y2="10"></line>
                        </svg>
                        Forma de Pagamento
                    </span>
                    <span class="detail-value"><?php echo $pedido['metodo_pagamento']; ?></span>
                </div>

                <?php if (!empty($detalhes_pagamento)) { ?>
                    <div class="payment-details-box">
                        <?php if ($pedido['metodo_pagamento'] === 'PIX' && !empty($pedido['codigo_pix'])) { ?>
                            <div class="pix-payment">
                                <h4>Pagamento via PIX</h4>
                                <p>Use o código abaixo para realizar o pagamento:</p>
                                <div class="pix-code">
                                    <code><?php echo $pedido['codigo_pix']; ?></code>
                                    <button onclick="copiarCodigoPix()" class="btn-copy" title="Copiar código">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                                        </svg>
                                    </button>
                                </div>
                                <p class="pix-info">Após o pagamento, seu pedido será processado automaticamente.</p>
                            </div>
                        <?php } elseif (isset($detalhes_pagamento['numero_cartao'])) { ?>
                            <div class="card-payment">
                                <p><strong>Cartão:</strong> <?php echo $detalhes_pagamento['numero_cartao']; ?></p>
                                <p><strong>Titular:</strong> <?php echo $detalhes_pagamento['nome_titular']; ?></p>
                                <?php if (isset($detalhes_pagamento['parcelas']) && $detalhes_pagamento['parcelas'] > 1) { ?>
                                    <p><strong>Parcelamento:</strong> <?php echo $detalhes_pagamento['parcelas']; ?>x de R$ <?php echo number_format($pedido['total'] / $detalhes_pagamento['parcelas'], 2, ',', '.'); ?></p>
                                <?php } ?>
                            </div>
                        <?php } elseif (isset($detalhes_pagamento['troco_para'])) { ?>
                            <div class="cash-payment">
                                <p><strong>Troco para:</strong> <?php echo $detalhes_pagamento['troco_para']; ?></p>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <div class="detail-row total-row">
                    <span class="detail-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="1" x2="12" y2="23"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                        Total
                    </span>
                    <span class="detail-value total-value">R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></span>
                </div>
            </div>
        </section>

        <!-- Itens do Pedido -->
        <section class="order-items-card">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                Itens do Pedido
            </h2>

            <div class="items-list">
                <?php foreach ($itens as $item) { ?>
                    <div class="order-item">
                        <?php if (!empty($item['imagem'])) { ?>
                            <div class="item-image" style="background-image: url('<?php echo $item['imagem']; ?>')"></div>
                        <?php } else { ?>
                            <div class="item-image item-no-image">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                            </div>
                        <?php } ?>
                        
                        <div class="item-details">
                            <strong class="item-name"><?php echo htmlspecialchars($item['nome']); ?></strong>
                            <?php if (!empty($item['observacao'])) { ?>
                                <span class="item-obs">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                    </svg>
                                    <?php echo htmlspecialchars($item['observacao']); ?>
                                </span>
                            <?php } ?>
                        </div>
                        
                        <span class="item-price">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></span>
                    </div>
                <?php } ?>
            </div>
        </section>

        <!-- Ações -->
        <div class="action-buttons">
            <a href="meus_pedidos.php" class="btn btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Ver Meus Pedidos
            </a>
            
            <a href="index.php" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                Voltar ao Início
            </a>
        </div>
    </main>

    <!-- Menu de Navegação Fixo -->
    <footer>
        <nav class="mobile-nav">
            <ul class="menu">
                <li><a href="index.php"><img src="img/assets/home_icon.svg" alt="Início" />Início</a></li>
                <li><a href="cardapio.php"><img src="img/assets/menu_icon.svg" alt="Cardápio" />Cardápio</a></li>
                <li><a href="gisers.php"><img src="img/assets/gisers_icon.svg" alt="Gisers" />Gisers</a></li>
                <li><a href="sacola.php"><img src="img/assets/bag_icon.svg" alt="Sacola" />Sacola</a></li>
            </ul>
        </nav>
    </footer>

    <!-- Scripts -->
    <script>
        // ========================================
        // COPIAR CÓDIGO PIX
        // ========================================
        function copiarCodigoPix() {
            const codigo = '<?php echo $pedido['codigo_pix'] ?? ''; ?>';
            
            navigator.clipboard.writeText(codigo).then(() => {
                const btn = document.querySelector('.btn-copy');
                const originalHTML = btn.innerHTML;
                
                btn.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                `;
                btn.style.background = '#28a745';
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.style.background = '';
                }, 2000);
            }).catch(err => {
                alert('Erro ao copiar código: ' + err);
            });
        }

        // ========================================
        // ACESSIBILIDADE
        // ========================================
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

        // Restaura preferências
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

        // ========================================
        // ANIMAÇÃO DE ENTRADA
        // ========================================
        window.addEventListener('DOMContentLoaded', () => {
            const elements = document.querySelectorAll('.order-info-card, .order-items-card, .action-buttons');
            
            elements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, 300 + (index * 150));
            });
        });
    </script>
</body>
</html>