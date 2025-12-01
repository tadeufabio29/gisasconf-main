<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Busca informações do usuário
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    session_destroy();
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gisas | Minha Conta</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="minha_conta.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
                <a href="perfil.php" class="back-button" aria-label="Voltar">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="page-title">Minha Conta</h1>
            </div>
        </div>
    </header>

    <main class="container">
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

        <!-- Perfil do Usuário -->
        <section class="profile-section">
            <div class="profile-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                </svg>
            </div>
            <h2 class="profile-name"><?php echo htmlspecialchars($usuario['nome']); ?></h2>
            <p class="profile-email"><?php echo htmlspecialchars($usuario['email']); ?></p>
        </section>

        <!-- Seção: Informações Pessoais -->
        <section class="account-section">
            <h2 class="section-title">
                <i class="bi bi-person-circle"></i>
                Informações Pessoais
            </h2>

            <form method="POST" action="atualizar_conta.php" id="formInfoPessoais">
                <div class="form-group">
                    <label for="nome">
                        <i class="bi bi-person"></i>
                        Nome Completo
                    </label>
                    <input 
                        type="text" 
                        id="nome" 
                        name="nome" 
                        value="<?php echo htmlspecialchars($usuario['nome']); ?>" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="bi bi-envelope"></i>
                        E-mail
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo htmlspecialchars($usuario['email']); ?>" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="telefone">
                        <i class="bi bi-phone"></i>
                        Telefone
                    </label>
                    <input 
                        type="tel" 
                        id="telefone" 
                        name="telefone" 
                        value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>" 
                        placeholder="(00) 00000-0000"
                        oninput="formatarTelefone(this)"
                    >
                </div>

                <button type="submit" name="tipo" value="info_pessoais" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i>
                    Salvar Alterações
                </button>
            </form>
        </section>

        <!-- Seção: Alterar Senha -->
        <section class="account-section">
            <h2 class="section-title">
                <i class="bi bi-shield-lock"></i>
                Segurança
            </h2>

            <form method="POST" action="atualizar_conta.php" id="formSenha">
                <div class="form-group">
                    <label for="senha_atual">
                        <i class="bi bi-lock"></i>
                        Senha Atual
                    </label>
                    <div class="password-input">
                        <input 
                            type="password" 
                            id="senha_atual" 
                            name="senha_atual" 
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('senha_atual')">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="senha_nova">
                        <i class="bi bi-lock-fill"></i>
                        Nova Senha
                    </label>
                    <div class="password-input">
                        <input 
                            type="password" 
                            id="senha_nova" 
                            name="senha_nova" 
                            minlength="6"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('senha_nova')">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small class="help-text">Mínimo de 6 caracteres</small>
                </div>

                <div class="form-group">
                    <label for="senha_confirma">
                        <i class="bi bi-lock-fill"></i>
                        Confirmar Nova Senha
                    </label>
                    <div class="password-input">
                        <input 
                            type="password" 
                            id="senha_confirma" 
                            name="senha_confirma" 
                            minlength="6"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword('senha_confirma')">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" name="tipo" value="alterar_senha" class="btn btn-primary">
                    <i class="bi bi-shield-check"></i>
                    Alterar Senha
                </button>
            </form>
        </section>

        <!-- Seção: Informações da Conta -->
        <section class="account-section info-only">
            <h2 class="section-title">
                <i class="bi bi-info-circle"></i>
                Informações da Conta
            </h2>

            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">
                        <i class="bi bi-calendar3"></i>
                        Membro desde
                    </span>
                    <span class="info-value">
                        <?php echo date('d/m/Y', strtotime($usuario['criado_em'])); ?>
                    </span>
                </div>

                <div class="info-item">
                    <span class="info-label">
                        <i class="bi bi-clock-history"></i>
                        Última atualização
                    </span>
                    <span class="info-value">
                        <?php 
                        $atualizado = $usuario['atualizado_em'] ?? $usuario['criado_em'];
                        echo date('d/m/Y H:i', strtotime($atualizado)); 
                        ?>
                    </span>
                </div>
            </div>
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
        // FORMATAÇÃO DE TELEFONE
        // ========================================
        function formatarTelefone(input) {
            let value = input.value.replace(/\D/g, '');
            
            if (value.length <= 10) {
                // Formato: (00) 0000-0000
                value = value.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
            } else {
                // Formato: (00) 00000-0000
                value = value.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
            }
            
            input.value = value;
        }

        // ========================================
        // TOGGLE PASSWORD VISIBILITY
        // ========================================
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const button = input.parentElement.querySelector('.toggle-password');
            const icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // ========================================
        // VALIDAÇÃO DE SENHA
        // ========================================
        document.getElementById('formSenha').addEventListener('submit', function(e) {
            const senhaNova = document.getElementById('senha_nova').value;
            const senhaConfirma = document.getElementById('senha_confirma').value;
            
            if (senhaNova !== senhaConfirma) {
                e.preventDefault();
                alert('As senhas não coincidem!');
                return false;
            }
            
            if (senhaNova.length < 6) {
                e.preventDefault();
                alert('A senha deve ter no mínimo 6 caracteres!');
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