<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Busca informações do usuário
$stmt = $conn->prepare("SELECT nome, email FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

$nome_usuario = $usuario['nome'] ?? 'Giser';
$email_usuario = $usuario['email'] ?? '';

// Busca total de pedidos
$stmt_pedidos = $conn->prepare("SELECT COUNT(*) as total FROM pedidos WHERE usuario_id = ?");
$stmt_pedidos->bind_param("i", $usuario_id);
$stmt_pedidos->execute();
$result_pedidos = $stmt_pedidos->get_result();
$pedidos_data = $result_pedidos->fetch_assoc();
$total_pedidos = $pedidos_data['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Meu Perfil</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="perfil.css?v=<?php echo time(); ?>">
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

    <main>
        <!-- Perfil do Usuário -->
        <section class="perfil">
            <p>Olá <strong><?php echo htmlspecialchars($nome_usuario); ?></strong>! Bem-vindo(a) à sua conta.</p>
            <div class="perfil-item">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                </svg>
            </div>
            <div class="perfil-stats">
                <div class="stat-item">
                    <i class="bi bi-bag-check"></i>
                    <div>
                        <strong><?php echo $total_pedidos; ?></strong>
                        <span>Pedidos</span>
                    </div>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <i class="bi bi-envelope"></i>
                    <div>
                        <strong><?php echo strlen($email_usuario) > 20 ? substr($email_usuario, 0, 20) . '...' : $email_usuario; ?></strong>
                        <span>E-mail</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu de opções -->
        <section class="menu-opcoes">
            <!-- Minha Conta -->
            <a href="minha_conta.php" class="menu-item">
                <i class="bi bi-person-circle"></i>
                <div>
                    <h3>Minha Conta</h3>
                    <p>Minhas informações da conta</p>
                </div>
                <i class="bi bi-chevron-right arrow"></i>
            </a>

            <!-- Meus Pedidos -->
            <a href="meus_pedidos.php" class="menu-item">
                <i class="bi bi-bag-check"></i>
                <div>
                    <h3>Meus Pedidos</h3>
                    <p>Histórico de pedidos</p>
                </div>
                <i class="bi bi-chevron-right arrow"></i>
            </a>

            <!-- Notificações -->
            <a href="notificacao.php" class="menu-item">
                <i class="bi bi-bell"></i>
                <div>
                    <h3>Notificações</h3>
                    <p>Minha central de notificações</p>
                </div>
                <i class="bi bi-chevron-right arrow"></i>
            </a>

            <!-- Pagamentos -->
            <a href="pagamentos.php" class="menu-item">
                <i class="bi bi-credit-card"></i>
                <div>
                    <h3>Pagamentos</h3>
                    <p>Cartões e seus saldos</p>
                </div>
                <i class="bi bi-chevron-right arrow"></i>
            </a>

            <!-- Endereços -->
            <a href="enderecos.php" class="menu-item">
                <i class="bi bi-geo-alt"></i>
                <div>
                    <h3>Endereços</h3>
                    <p>Seus endereços salvos</p>
                </div>
                <i class="bi bi-chevron-right arrow"></i>
            </a>

            <!-- Configurações -->
            <a href="configuracoes.php" class="menu-item">
                <i class="bi bi-gear"></i>
                <div>
                    <h3>Configurações</h3>
                    <p>Ajustes do sistema</p>
                </div>
                <i class="bi bi-chevron-right arrow"></i>
            </a>
        </section>

        <!-- Botão de sair -->
        <section class="sair">
            <a href="logout.php" id="botao-sair">
                <i class="bi bi-box-arrow-right"></i>
                Sair da Conta
            </a>
        </section>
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