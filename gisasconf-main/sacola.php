<?php
session_start();
include('conexao.php');

// Criar sacola se não existir
if (!isset($_SESSION['sacola'])) {
    $_SESSION['sacola'] = [];
}

/* ========================================
   REMOVER ITEM (APENAS DA SESSÃO)
======================================== */
if (isset($_POST['remove'])) {
    $index = intval($_POST['index']);

    if (isset($_SESSION['sacola'][$index])) {
        // Remove apenas da sessão
        unset($_SESSION['sacola'][$index]);
        $_SESSION['sacola'] = array_values($_SESSION['sacola']);
    }
}

/* ========================================
   ADICIONAR ITEM (APENAS NA SESSÃO)
======================================== */
if (isset($_POST['add'])) {
    $id = intval($_POST['id']);
    $obs = $_POST['obs'] ?? '';

    $result = $conn->query("SELECT * FROM produtos WHERE id = $id LIMIT 1");
    $produto = $result->fetch_assoc();

    if ($produto) {
        // Salva APENAS na sessão
        $_SESSION['sacola'][] = [
            'id' => $produto['id'],
            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'imagem' => $produto['imagem'],
            'obs' => $obs
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gisas | Sacola</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="sacola.css?v=<?php echo time(); ?>">
</head>

<body>
    <header>
        <!-- Banner Principal -->
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png" />
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png" />
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy" />
        </picture>

        <!-- Cabeçalho da Página -->
        <div class="page-header">
            <div class="header-content">
                <a href="index.php" class="back-button" aria-label="Voltar">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="page-title">Sua Sacola</h1>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if (empty($_SESSION['sacola'])) { ?>
            <!-- Estado Vazio -->
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <h3>Sua sacola está vazia</h3>
                <p>Adicione produtos deliciosos do nosso cardápio!</p>
                <a href="cardapio.php" class="btn-voltar-cardapio">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12h18M3 12l6-6m-6 6l6 6"/>
                    </svg>
                    Ver Cardápio
                </a>
            </div>

        <?php } else { ?>
            <!-- Lista de Itens -->
            <section class="cart-items">
                <?php foreach ($_SESSION['sacola'] as $index => $item) { ?>
                    <div class="cart-item">
                        <div class="item-image" style="background-image: url('<?php echo $item['imagem']; ?>')"></div>
                        
                        <div class="item-info">
                            <h3 class="item-title"><?php echo htmlspecialchars($item['nome']); ?></h3>
                            
                            <?php if (!empty($item['obs'])) { ?>
                                <p class="item-observation">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                        <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                    <?php echo htmlspecialchars($item['obs']); ?>
                                </p>
                            <?php } ?>
                            
                            <div class="item-actions">
                                <span class="item-price">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></span>
                                
                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <button type="submit" name="remove" class="btn-remove" aria-label="Remover item">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                        Remover
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </section>

            <!-- Resumo do Pedido -->
            <section class="cart-summary">
                <?php 
                    $total = 0;
                    foreach ($_SESSION['sacola'] as $item) {
                        $total += $item['preco'];
                    }
                ?>
                <div class="summary-row">
                    <span>Subtotal (<?php echo count($_SESSION['sacola']); ?> itens)</span>
                    <strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
                </div>
                
                <a href="finalizar_pedido.php" class="btn-finalizar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="9 11 12 14 22 4"></polyline>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                    Finalizar Pedido
                </a>
            </section>
        <?php } ?>
    </main>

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
                    <a href="gisers.php">
                        <img src="img/assets/gisers_icon.svg" alt="Gisers" />
                        Gisers
                    </a>
                </li>
                <li>
                    <a href="sacola.php" class="active">
                        <img src="img/assets/bag_icon.svg" alt="Sacola" />
                        Sacola
                    </a>
                </li>
            </ul>
        </nav>
    </footer>

    <script>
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

        const observador = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });

        document.querySelectorAll('.cart-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.6s ease-out ${index * 0.1}s`;
            observador.observe(item);
        });
    </script>
</body>
</html>