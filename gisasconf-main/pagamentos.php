<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Busca cartões salvos do usuário
$stmt = $conn->prepare("SELECT * FROM cartoes WHERE usuario_id = ? ORDER BY principal DESC, id DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$cartoes = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Pagamentos</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="pagamentos.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    
    <header>
        <!-- Banner Principal -->
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png">
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png">
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy">
        </picture>
    </header>

    <!-- Cabeçalho da Página -->
    <div class="page-header">
        <div class="header-content">
            <a href="perfil.php" class="back-button" aria-label="Voltar">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="page-title">Pagamentos</h1>
        </div>
    </div>

    <main class="container-main">
        <!-- Mensagens de Sucesso/Erro -->
        <?php if (isset($_SESSION['sucesso'])) { ?>
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span><?php echo $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?></span>
            </div>
        <?php } ?>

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

        <!-- Informações PIX -->
        <section class="pix-section">
            <div class="pix-header">
                <div class="pix-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                </div>
                <div>
                    <h2>Chave PIX Gisas</h2>
                    <p>Use nossa chave para pagamentos rápidos</p>
                </div>
            </div>
            
            <div class="pix-content">
                <div class="pix-key">
                    <span class="pix-label">Chave PIX (E-mail)</span>
                    <div class="pix-code">
                        <code id="chave-pix">gisas@doceria.com.br</code>
                        <button onclick="copiarChavePix()" class="btn-copy" title="Copiar chave">
                            <i class="bi bi-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cartões Salvos -->
        <section class="cards-section">
            <div class="section-header">
                <h2>
                    <i class="bi bi-credit-card-2-front"></i>
                    Meus Cartões
                </h2>
                <button onclick="abrirModalNovoCartao()" class="btn-add-card">
                    <i class="bi bi-plus-circle"></i>
                    Adicionar Cartão
                </button>
            </div>

            <?php if (empty($cartoes)) { ?>
                <div class="empty-state">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                        <line x1="1" y1="10" x2="23" y2="10"></line>
                    </svg>
                    <h3>Nenhum cartão cadastrado</h3>
                    <p>Adicione um cartão para facilitar seus pagamentos</p>
                </div>
            <?php } else { ?>
                <div class="cards-grid">
                    <?php foreach ($cartoes as $cartao) { ?>
                        <div class="card-item <?php echo $cartao['principal'] ? 'principal' : ''; ?>">
                            <?php if ($cartao['principal']) { ?>
                                <span class="badge-principal">
                                    <i class="bi bi-star-fill"></i>
                                    Principal
                                </span>
                            <?php } ?>
                            
                            <div class="card-visual">
                                <div class="card-chip">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="30" viewBox="0 0 40 30">
                                        <rect x="2" y="2" width="36" height="26" rx="3" fill="#FFD700" stroke="#DAA520" stroke-width="1.5"/>
                                        <line x1="10" y1="8" x2="30" y2="8" stroke="#DAA520" stroke-width="1"/>
                                        <line x1="10" y1="13" x2="30" y2="13" stroke="#DAA520" stroke-width="1"/>
                                        <line x1="10" y1="18" x2="25" y2="18" stroke="#DAA520" stroke-width="1"/>
                                    </svg>
                                </div>
                                
                                <div class="card-number">
                                    <?php echo htmlspecialchars($cartao['numero_mascarado']); ?>
                                </div>
                                
                                <div class="card-info">
                                    <div class="card-holder">
                                        <span class="label">Titular</span>
                                        <span class="value"><?php echo htmlspecialchars($cartao['nome_titular']); ?></span>
                                    </div>
                                    <div class="card-expiry">
                                        <span class="label">Validade</span>
                                        <span class="value"><?php echo htmlspecialchars($cartao['validade']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="card-brand">
                                    <i class="bi bi-credit-card"></i>
                                    <?php echo htmlspecialchars($cartao['bandeira']); ?>
                                </div>
                            </div>
                            
                            <div class="card-actions">
                                <?php if (!$cartao['principal']) { ?>
                                    <button onclick="tornarPrincipal(<?php echo $cartao['id']; ?>)" class="btn-action">
                                        <i class="bi bi-star"></i>
                                        Tornar Principal
                                    </button>
                                <?php } ?>
                                <button onclick="removerCartao(<?php echo $cartao['id']; ?>)" class="btn-action btn-remove">
                                    <i class="bi bi-trash"></i>
                                    Remover
                                </button>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </main>

    <!-- Modal Adicionar Cartão -->
    <div id="modalNovoCartao" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    <i class="bi bi-credit-card-2-front"></i>
                    Adicionar Novo Cartão
                </h3>
                <button onclick="fecharModal()" class="btn-close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            
            <form method="POST" action="gerenciar_cartao.php" id="formNovoCartao">
                <input type="hidden" name="acao" value="adicionar">
                
                <div class="form-group">
                    <label for="numero_cartao">
                        <i class="bi bi-credit-card"></i>
                        Número do Cartão
                    </label>
                    <input 
                        type="text" 
                        id="numero_cartao" 
                        name="numero_cartao" 
                        placeholder="0000 0000 0000 0000"
                        maxlength="19"
                        oninput="formatarNumeroCartao(this)"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="nome_titular">
                        <i class="bi bi-person"></i>
                        Nome do Titular
                    </label>
                    <input 
                        type="text" 
                        id="nome_titular" 
                        name="nome_titular" 
                        placeholder="Nome como está no cartão"
                        style="text-transform: uppercase"
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="validade">
                            <i class="bi bi-calendar"></i>
                            Validade
                        </label>
                        <input 
                            type="text" 
                            id="validade" 
                            name="validade" 
                            placeholder="MM/AA"
                            maxlength="5"
                            oninput="formatarValidade(this)"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="cvv">
                            <i class="bi bi-shield-lock"></i>
                            CVV
                        </label>
                        <input 
                            type="text" 
                            id="cvv" 
                            name="cvv" 
                            placeholder="000"
                            maxlength="4"
                            oninput="this.value = this.value.replace(/\D/g, '')"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="bandeira">
                        <i class="bi bi-credit-card-2-back"></i>
                        Bandeira
                    </label>
                    <select id="bandeira" name="bandeira" required>
                        <option value="">Selecione a bandeira</option>
                        <option value="Visa">Visa</option>
                        <option value="Mastercard">Mastercard</option>
                        <option value="Elo">Elo</option>
                        <option value="American Express">American Express</option>
                        <option value="Hipercard">Hipercard</option>
                    </select>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="principal" name="principal" value="1">
                    <label for="principal">Tornar este cartão como principal</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i>
                    Salvar Cartão
                </button>
            </form>
        </div>
    </div>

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
        // MODAL
        // ========================================
        function abrirModalNovoCartao() {
            document.getElementById('modalNovoCartao').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function fecharModal() {
            document.getElementById('modalNovoCartao').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Fecha modal ao clicar fora
        window.onclick = function(event) {
            const modal = document.getElementById('modalNovoCartao');
            if (event.target === modal) {
                fecharModal();
            }
        }

        // ========================================
        // FORMATAÇÃO
        // ========================================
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

        // ========================================
        // COPIAR CHAVE PIX
        // ========================================
        function copiarChavePix() {
            const chavePix = document.getElementById('chave-pix').textContent;
            
            navigator.clipboard.writeText(chavePix).then(() => {
                const btn = document.querySelector('.btn-copy');
                const originalHTML = btn.innerHTML;
                
                btn.innerHTML = '<i class="bi bi-check"></i>';
                btn.style.background = '#28a745';
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.style.background = '';
                }, 2000);
            });
        }

        // ========================================
        // GERENCIAR CARTÕES
        // ========================================
        function tornarPrincipal(cartaoId) {
            if (confirm('Deseja tornar este cartão como principal?')) {
                window.location.href = `gerenciar_cartao.php?acao=principal&id=${cartaoId}`;
            }
        }

        function removerCartao(cartaoId) {
            if (confirm('Tem certeza que deseja remover este cartão?')) {
                window.location.href = `gerenciar_cartao.php?acao=remover&id=${cartaoId}`;
            }
        }

        // ========================================
        // VALIDAÇÃO DO FORMULÁRIO
        // ========================================
        document.getElementById('formNovoCartao').addEventListener('submit', function(e) {
            const numero = document.getElementById('numero_cartao').value.replace(/\s/g, '');
            const nome = document.getElementById('nome_titular').value;
            const validade = document.getElementById('validade').value;
            const cvv = document.getElementById('cvv').value;
            
            if (numero.length < 13 || !nome || validade.length < 5 || cvv.length < 3) {
                e.preventDefault();
                alert('Por favor, preencha todos os campos corretamente.');
                return false;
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