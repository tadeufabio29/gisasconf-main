<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

// Redireciona se a sacola estiver vazia
if (empty($_SESSION['sacola'])) {
    header("Location: sacola.php");
    exit();
}

// Calcula o total
$total = 0;
foreach($_SESSION['sacola'] as $item) {
    $total += $item['preco'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gisas | Finalizar Pedido</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="finalizar_pedido.css?v=<?php echo time(); ?>">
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
                <a href="sacola.php" class="back-button" aria-label="Voltar">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="page-title">Finalizar Pedido</h1>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if (isset($_SESSION['erro'])) { ?>
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span><?php echo $_SESSION['erro']; unset($_SESSION['erro']); ?></span>
            </div>
        <?php } ?>

        <form method="POST" action="confirmar_pedido.php" id="formPagamento">
            
            <!-- Seção: Forma de Pagamento -->
            <section class="payment-section">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                        <line x1="1" y1="10" x2="23" y2="10"></line>
                    </svg>
                    Forma de Pagamento
                </h2>

                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="metodo_pagamento" value="pix" checked onchange="mostrarCamposPagamento('pix')">
                        <div class="payment-card">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            <span>PIX</span>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="metodo_pagamento" value="credito" onchange="mostrarCamposPagamento('credito')">
                        <div class="payment-card">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            <span>Crédito</span>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="metodo_pagamento" value="debito" onchange="mostrarCamposPagamento('debito')">
                        <div class="payment-card">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            <span>Débito</span>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="metodo_pagamento" value="dinheiro" onchange="mostrarCamposPagamento('dinheiro')">
                        <div class="payment-card">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Dinheiro</span>
                        </div>
                    </label>
                </div>

                <!-- Campos PIX -->
                <div id="campos-pix" class="payment-details active">
                    <div class="pix-info">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <h3>Pagamento via PIX</h3>
                        <p>Após confirmar o pedido, você receberá o QR Code para pagamento.</p>
                        <div class="pix-highlight">
                            <strong>Chave PIX:</strong> gisas@doceria.com.br
                        </div>
                    </div>
                </div>

                <!-- Campos Cartão de Crédito -->
                <div id="campos-credito" class="payment-details">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="numero_cartao">Número do Cartão</label>
                            <input 
                                type="text" 
                                id="numero_cartao" 
                                name="numero_cartao" 
                                placeholder="0000 0000 0000 0000"
                                maxlength="19"
                                oninput="formatarNumeroCartao(this)"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="nome_cartao">Nome no Cartão</label>
                            <input 
                                type="text" 
                                id="nome_cartao" 
                                name="nome_cartao" 
                                placeholder="Nome como está no cartão"
                                style="text-transform: uppercase"
                            >
                        </div>

                        <div class="form-group">
                            <label for="validade">Validade</label>
                            <input 
                                type="text" 
                                id="validade" 
                                name="validade" 
                                placeholder="MM/AA"
                                maxlength="5"
                                oninput="formatarValidade(this)"
                            >
                        </div>

                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input 
                                type="text" 
                                id="cvv" 
                                name="cvv" 
                                placeholder="000"
                                maxlength="4"
                                oninput="this.value = this.value.replace(/\D/g, '')"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="parcelas">Parcelas</label>
                            <select id="parcelas" name="parcelas">
                                <option value="1">1x de R$ <?php echo number_format($total, 2, ',', '.'); ?> sem juros</option>
                                <option value="2">2x de R$ <?php echo number_format($total/2, 2, ',', '.'); ?> sem juros</option>
                                <option value="3">3x de R$ <?php echo number_format($total/3, 2, ',', '.'); ?> sem juros</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Campos Cartão de Débito -->
                <div id="campos-debito" class="payment-details">
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="numero_cartao_debito">Número do Cartão</label>
                            <input 
                                type="text" 
                                id="numero_cartao_debito" 
                                name="numero_cartao_debito" 
                                placeholder="0000 0000 0000 0000"
                                maxlength="19"
                                oninput="formatarNumeroCartao(this)"
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="nome_cartao_debito">Nome no Cartão</label>
                            <input 
                                type="text" 
                                id="nome_cartao_debito" 
                                name="nome_cartao_debito" 
                                placeholder="Nome como está no cartão"
                                style="text-transform: uppercase"
                            >
                        </div>

                        <div class="form-group">
                            <label for="validade_debito">Validade</label>
                            <input 
                                type="text" 
                                id="validade_debito" 
                                name="validade_debito" 
                                placeholder="MM/AA"
                                maxlength="5"
                                oninput="formatarValidade(this)"
                            >
                        </div>

                        <div class="form-group">
                            <label for="cvv_debito">CVV</label>
                            <input 
                                type="text" 
                                id="cvv_debito" 
                                name="cvv_debito" 
                                placeholder="000"
                                maxlength="4"
                                oninput="this.value = this.value.replace(/\D/g, '')"
                            >
                        </div>
                    </div>
                </div>

                <!-- Campos Dinheiro -->
                <div id="campos-dinheiro" class="payment-details">
                    <div class="form-group full-width">
                        <label for="troco">Precisa de troco?</label>
                        <select id="troco" name="troco" onchange="toggleTroco(this)">
                            <option value="nao">Não preciso de troco</option>
                            <option value="sim">Sim, preciso de troco</option>
                        </select>
                    </div>

                    <div id="campo-valor-troco" class="form-group full-width" style="display: none;">
                        <label for="valor_troco">Troco para quanto?</label>
                        <input 
                            type="text" 
                            id="valor_troco" 
                            name="valor_troco" 
                            placeholder="R$ 0,00"
                            oninput="formatarMoeda(this)"
                        >
                    </div>
                </div>
            </section>

            <!-- Seção: Resumo do Pedido -->
            <section class="order-summary">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    Resumo do Pedido
                </h2>

                <div class="items-list">
                    <?php foreach($_SESSION['sacola'] as $item) { ?>
                        <div class="summary-item">
                            <div class="item-image-small" style="background-image: url('<?php echo $item['imagem']; ?>')"></div>
                            <div class="item-details">
                                <strong><?php echo htmlspecialchars($item['nome']); ?></strong>
                                <?php if (!empty($item['obs'])) { ?>
                                    <span class="item-obs"><?php echo htmlspecialchars($item['obs']); ?></span>
                                <?php } ?>
                            </div>
                            <span class="item-price-small">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></span>
                        </div>
                    <?php } ?>
                </div>

                <div class="total-section">
                    <div class="total-row">
                        <span>Subtotal (<?php echo count($_SESSION['sacola']); ?> itens)</span>
                        <strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
                    </div>
                    <div class="total-row highlight">
                        <span>Total a Pagar</span>
                        <strong class="total-value">R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
                    </div>
                </div>
            </section>

            <input type="hidden" name="total" value="<?php echo $total; ?>">

            <button type="submit" class="btn-confirmar">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 11 12 14 22 4"></polyline>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                </svg>
                Confirmar Pedido
            </button>
        </form>
    </main>

    <!-- Menu de Navegação Fixo -->
    <footer>
        <nav class="mobile-nav">
            <ul class="menu">
                <li><a href="index.php"><img src="img/assets/home_icon.svg" alt="Início" />Início</a></li>
                <li><a href="cardapio.php"><img src="img/assets/menu_icon.svg" alt="Cardápio" />Cardápio</a></li>
                <li><a href="gisers.php"><img src="img/assets/gisers_icon.svg" alt="Gisers" />Gisers</a></li>
                <li><a href="sacola.php" class="active"><img src="img/assets/bag_icon.svg" alt="Sacola" />Sacola</a></li>
            </ul>
        </nav>
    </footer>

    <!-- Scripts -->
    <script>
        // ========================================
        // FUNÇÕES DE PAGAMENTO
        // ========================================
        function mostrarCamposPagamento(metodo) {
            // Esconde todos os campos
            document.querySelectorAll('.payment-details').forEach(el => {
                el.classList.remove('active');
            });

            // Mostra o campo selecionado
            const campoAtivo = document.getElementById(`campos-${metodo}`);
            if (campoAtivo) {
                campoAtivo.classList.add('active');
            }

            // Limpa campos dos outros métodos
            if (metodo !== 'credito') {
                document.getElementById('numero_cartao').value = '';
                document.getElementById('nome_cartao').value = '';
                document.getElementById('validade').value = '';
                document.getElementById('cvv').value = '';
            }
            if (metodo !== 'debito') {
                document.getElementById('numero_cartao_debito').value = '';
                document.getElementById('nome_cartao_debito').value = '';
                document.getElementById('validade_debito').value = '';
                document.getElementById('cvv_debito').value = '';
            }
            if (metodo !== 'dinheiro') {
                document.getElementById('troco').value = 'nao';
                document.getElementById('valor_troco').value = '';
                document.getElementById('campo-valor-troco').style.display = 'none';
            }
        }

        function formatarNumeroCartao(input) {
            let value = input.value.replace(/\D/g, '');
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            input.value = value;
        }

        function formatarValidade(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            input.value = value;
        }

        function toggleTroco(select) {
            const campoValor = document.getElementById('campo-valor-troco');
            if (select.value === 'sim') {
                campoValor.style.display = 'block';
            } else {
                campoValor.style.display = 'none';
                document.getElementById('valor_troco').value = '';
            }
        }

        function formatarMoeda(input) {
            let value = input.value.replace(/\D/g, '');
            value = (value / 100).toFixed(2);
            value = value.replace('.', ',');
            value = value.replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
            input.value = 'R$ ' + value;
        }

        // Validação do formulário
        document.getElementById('formPagamento').addEventListener('submit', function(e) {
            const metodo = document.querySelector('input[name="metodo_pagamento"]:checked').value;
            
            if (metodo === 'credito') {
                const numero = document.getElementById('numero_cartao').value.replace(/\s/g, '');
                const nome = document.getElementById('nome_cartao').value;
                const validade = document.getElementById('validade').value;
                const cvv = document.getElementById('cvv').value;
                
                if (!numero || numero.length < 13 || !nome || !validade || validade.length < 5 || !cvv || cvv.length < 3) {
                    e.preventDefault();
                    alert('Por favor, preencha todos os dados do cartão de crédito.');
                    return;
                }
            }
            
            if (metodo === 'debito') {
                const numero = document.getElementById('numero_cartao_debito').value.replace(/\s/g, '');
                const nome = document.getElementById('nome_cartao_debito').value;
                const validade = document.getElementById('validade_debito').value;
                const cvv = document.getElementById('cvv_debito').value;
                
                if (!numero || numero.length < 13 || !nome || !validade || validade.length < 5 || !cvv || cvv.length < 3) {
                    e.preventDefault();
                    alert('Por favor, preencha todos os dados do cartão de débito.');
                    return;
                }
            }
            
            if (metodo === 'dinheiro') {
                const troco = document.getElementById('troco').value;
                if (troco === 'sim') {
                    const valorTroco = document.getElementById('valor_troco').value;
                    if (!valorTroco) {
                        e.preventDefault();
                        alert('Por favor, informe o valor para o troco.');
                        return;
                    }
                }
            }
        });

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
    </script>
</body>
</html>