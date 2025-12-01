<?php
session_start();
include('conexao.php');

// Se já estiver logado, redireciona
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

// Processa o login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    
    if (empty($email) || empty($senha)) {
        $error = "Por favor, preencha todos os campos!";
    } else {
        // Busca usuário
        $stmt = $conn->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $usuario = $result->fetch_assoc();
            
            // Verifica a senha
            if (password_verify($senha, $usuario['senha'])) {
                // Login correto - vai para verificação de CPF
                $_SESSION['usuario_temp_id'] = $usuario['id'];
                $_SESSION['verificacao_pendente'] = true;
                
                header("Location: verificar_2fa.php");
                exit();
            } else {
                $error = "E-mail ou senha incorretos!";
            }
        } else {
            $error = "E-mail ou senha incorretos!";
        }
        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Login</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="cadastro_style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div class="image-container">
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png">
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png">
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy">
        </picture>
    </div>

    <div class="cadastro-container" style="max-width: 500px;">
        <div class="cadastro-card">
            <form method="POST" action="" id="loginForm">
                <img src="img/assets/logo_gisas.png" alt="Logo Gisas" class="logo">
                
                <h2 class="cadastro-title">Entrar</h2>
                <p class="cadastro-subtitle">Acesse sua conta</p>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="input-group">
                    <label for="email">
                        <i class="bi bi-envelope"></i>
                        E-mail
                    </label>
                    <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="input-group">
                    <label for="senha">
                        <i class="bi bi-lock"></i>
                        Senha
                    </label>
                    <div class="password-wrapper">
                        <input type="password" id="senha" name="senha" placeholder="Sua senha" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('senha', 'eye-senha')">
                            <i class="bi bi-eye" id="eye-senha"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btnLogin">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Entrar
                </button>

                <div class="links-container">
                    <a href="cadastro.php" class="link-secondary">
                        <i class="bi bi-person-plus"></i>
                        Não tem uma conta? <strong>Cadastre-se</strong>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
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

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btnLogin = document.getElementById('btnLogin');
            btnLogin.classList.add('loading');
            btnLogin.disabled = true;
        });

        // Acessibilidade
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
    </script>
</body>
</html>