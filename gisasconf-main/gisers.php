<?php
session_start();
include('conexao.php');
include('gisers_functions.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

/* ========================================
   PROCESSAR RESGATE
======================================== */
if (isset($_POST['resgatar'])) {
    $recompensa_id = intval($_POST['recompensa_id']);
    $resultado = gisers_resgatar($conn, $usuario_id, $recompensa_id);
    
    if ($resultado['sucesso']) {
        $mensagem_sucesso = $resultado['mensagem'] . "<br><strong>Código:</strong> " . $resultado['codigo'];
    } else {
        $mensagem_erro = $resultado['mensagem'];
    }
}

/* ========================================
   BUSCAR DADOS DO USUÁRIO
======================================== */
$pontos = gisers_get_pontos($conn, $usuario_id);
$recompensas = gisers_get_recompensas($conn, $usuario_id);
$historico = gisers_get_historico($conn, $usuario_id, 5);
$resgates = gisers_get_resgates($conn, $usuario_id);
$proximo_nivel = gisers_pontos_proximo_nivel($conn, $usuario_id);

// Busca nome do usuário
$usuario = $conn->query("SELECT nome FROM usuarios WHERE id = $usuario_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Gisers - Programa de Pontos</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="gisers.css?v=<?php echo time(); ?>">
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
                <h1 class="page-title">✨ Gisers - Programa de Pontos</h1>
            </div>
            <p class="page-subtitle">Ganhe pontos a cada compra e troque por recompensas!</p>
        </div>
    </header>

    <main class="container">
        <?php if (isset($mensagem_sucesso)) { ?>
            <!-- Mensagem de Sucesso -->
            <div class="gisers-alert gisers-alert-success"><?php echo $mensagem_sucesso; ?></div>
        <?php } ?>
        
        <?php if (isset($mensagem_erro)) { ?>
            <!-- Mensagem de Erro -->
            <div class="gisers-alert gisers-alert-error"><?php echo $mensagem_erro; ?></div>
        <?php } ?>

        <!-- Card de Pontos -->
        <section class="pontos-card">
            <div class="pontos-header">
                <div class="usuario-nome">Olá, <?php echo htmlspecialchars($usuario['nome']); ?>! 👋</div>
                <div class="nivel-badge nivel-<?php echo $pontos['nivel']; ?>">
                    <?php echo $pontos['nivel']; ?>
                </div>
            </div>

            <div class="pontos-display">
                <div class="pontos-numero"><?php echo number_format($pontos['pontos_disponiveis'], 0, '', '.'); ?></div>
                <div class="pontos-label">pontos disponíveis</div>
            </div>

            <div class="pontos-stats">
                <div class="stat-item">
                    <div class="stat-numero"><?php echo number_format($pontos['pontos_totais'], 0, '', '.'); ?></div>
                    <div class="stat-label">Total Acumulado</div>
                </div>
                <div class="stat-item">
                    <div class="stat-numero"><?php echo number_format($pontos['pontos_usados'], 0, '', '.'); ?></div>
                    <div class="stat-label">Pontos Usados</div>
                </div>
                <div class="stat-item">
                    <div class="stat-numero"><?php echo $pontos['nivel']; ?></div>
                    <div class="stat-label">Nível Atual</div>
                </div>
            </div>

            <?php if ($proximo_nivel['pontos_faltam'] > 0) { 
                $progresso = (($pontos['pontos_totais']) / ($pontos['pontos_totais'] + $proximo_nivel['pontos_faltam'])) * 100;
            ?>
            <div class="nivel-progresso">
                <div class="progresso-label">
                    <span>Próximo nível: <?php echo $proximo_nivel['proximo_nivel']; ?></span>
                    <span><?php echo number_format($proximo_nivel['pontos_faltam'], 0, '', '.'); ?> pontos faltam</span>
                </div>
                <div class="progresso-barra">
                    <div class="progresso-fill" style="width: <?php echo $progresso; ?>%"></div>
                </div>
            </div>
            <?php } ?>
        </section>

        <!-- Recompensas Disponíveis -->
        <section class="recompensas-section">
            <h2 class="section-title">
                <span>🎁</span>
                Recompensas Disponíveis
            </h2>

            <div class="recompensas-grid">
                <?php foreach ($recompensas as $rec) { ?>
                    <div class="recompensa-card">
                        <div class="recompensa-header">
                            <div class="recompensa-nome"><?php echo htmlspecialchars($rec['nome']); ?></div>
                            <span class="recompensa-tipo tipo-<?php echo $rec['tipo']; ?>">
                                <?php 
                                    $tipos = [
                                        'desconto' => 'Desconto',
                                        'frete_gratis' => 'Frete Grátis',
                                        'brinde' => 'Brinde'
                                    ];
                                    echo $tipos[$rec['tipo']];
                                ?>
                            </span>
                        </div>
                        <p class="recompensa-desc"><?php echo htmlspecialchars($rec['descricao']); ?></p>
                        <div class="recompensa-pontos">
                            <span class="pontos-custo"><?php echo number_format($rec['pontos_necessarios'], 0, '', '.'); ?> pts</span>
                            <form method="POST" style="margin: 0;">
                                <input type="hidden" name="recompensa_id" value="<?php echo $rec['id']; ?>">
                                <button 
                                    type="submit" 
                                    name="resgatar" 
                                    class="btn-resgatar"
                                    <?php echo $rec['pode_resgatar'] ? '' : 'disabled'; ?>
                                >
                                    <?php echo $rec['pode_resgatar'] ? 'Resgatar' : 'Pontos Insuficientes'; ?>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>

        <!-- Meus Resgates Ativos -->
        <?php if (!empty($resgates)) { ?>
        <section class="cupons-section">
            <h2 class="section-title">
                <span>🎟️</span>
                Meus Cupons Ativos
            </h2>

            <?php foreach ($resgates as $resgate) { ?>
                <div class="resgate-item">
                    <div class="resgate-header">
                        <strong class="resgate-nome"><?php echo htmlspecialchars($resgate['nome']); ?></strong>
                        <span class="validade">
                            Válido até <?php echo date('d/m/Y', strtotime($resgate['data_expiracao'])); ?>
                        </span>
                    </div>
                    <p class="resgate-desc"><?php echo htmlspecialchars($resgate['descricao']); ?></p>
                    <div class="codigo-resgate"><?php echo $resgate['codigo_resgate']; ?></div>
                    <p class="codigo-info">
                        Use este código ao finalizar seu pedido
                    </p>
                </div>
            <?php } ?>
        </section>
        <?php } ?>

        <!-- Histórico Recente -->
        <?php if (!empty($historico)) { ?>
        <section class="historico-section">
            <h2 class="section-title">
                <span>📊</span>
                Histórico Recente
            </h2>

            <?php foreach ($historico as $h) { ?>
                <div class="historico-item">
                    <div class="historico-desc">
                        <div class="historico-titulo"><?php echo htmlspecialchars($h['descricao']); ?></div>
                        <div class="historico-data"><?php echo date('d/m/Y H:i', strtotime($h['criado_em'])); ?></div>
                    </div>
                    <div class="historico-pontos <?php echo $h['tipo']; ?>">
                        <?php echo $h['pontos'] > 0 ? '+' : ''; ?><?php echo number_format($h['pontos'], 0, '', '.'); ?>
                    </div>
                </div>
            <?php } ?>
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
                    <a href="gisers.php" class="active">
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
        /* ========================================
           ACESSIBILIDADE
           ======================================== */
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

        /* ========================================
           ANIMAÇÕES DE ENTRADA
           ======================================== */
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

        // Anima cards
        document.querySelectorAll('.recompensa-card, .resgate-item, .historico-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.6s ease-out ${index * 0.1}s`;
            observador.observe(item);
        });
    </script>
</body>
</html>