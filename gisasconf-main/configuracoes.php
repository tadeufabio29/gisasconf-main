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
$stmt = $conn->prepare("SELECT nome, email, telefone, notificacoes_email, notificacoes_sms FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

// Salvar configurações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['salvar_notificacoes'])) {
        $notif_email = isset($_POST['notif_email']) ? 1 : 0;
        $notif_sms = isset($_POST['notif_sms']) ? 1 : 0;
        
        $stmt = $conn->prepare("UPDATE usuarios SET notificacoes_email = ?, notificacoes_sms = ? WHERE id = ?");
        $stmt->bind_param("iii", $notif_email, $notif_sms, $usuario_id);
        
        if ($stmt->execute()) {
            $success = "Configurações de notificações salvas com sucesso!";
        } else {
            $error = "Erro ao salvar configurações.";
        }
        $stmt->close();
        
        // Atualiza os dados
        $stmt = $conn->prepare("SELECT notificacoes_email, notificacoes_sms FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();
    }
    
    if (isset($_POST['excluir_conta'])) {
        $confirmacao = $_POST['confirmacao_exclusao'];
        
        if ($confirmacao === 'EXCLUIR') {
            // Exclui todos os dados relacionados ao usuário
            // Isso garante que não fique nada no banco de dados
            
            // Exclui resgates do usuário
            $conn->query("DELETE FROM gisers_resgates WHERE usuario_id = $usuario_id");
            
            // Exclui histórico de pontos
            $conn->query("DELETE FROM gisers_historico WHERE usuario_id = $usuario_id");
            
            // Exclui pontos do usuário
            $conn->query("DELETE FROM gisers_pontos WHERE usuario_id = $usuario_id");
            
            // Exclui pedidos do usuário
            $conn->query("DELETE FROM pedidos WHERE usuario_id = $usuario_id");
            
            // Por fim, exclui o usuário
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->bind_param("i", $usuario_id);
            
            if ($stmt->execute()) {
                // Destrói a sessão completamente
                session_destroy();
                
                // Limpa todas as variáveis de sessão
                $_SESSION = array();
                
                // Remove o cookie de sessão se existir
                if (isset($_COOKIE[session_name()])) {
                    setcookie(session_name(), '', time()-3600, '/');
                }
                
                // Redireciona para o login
                header("Location: login.php");
                exit();
            }
        } else {
            $error = "Digite 'EXCLUIR' para confirmar a exclusão da conta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Configurações</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="configuracoes.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

    <div class="page-header">
        <div class="header-content">
            <a href="perfil.php" class="back-button">
                <svg viewBox="0 0 24 24">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <h2 class="page-title">Configurações</h2>
        </div>
    </div>

    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Aparência e Acessibilidade -->
        <div class="config-card">
            <h3 class="config-title">
                <i class="bi bi-palette"></i>
                Aparência e Acessibilidade
            </h3>
            <div class="config-content">
                <div class="config-item">
                    <div>
                        <h4>Tamanho da Fonte</h4>
                        <p>Ajuste o tamanho do texto para melhor visualização</p>
                    </div>
                    <div class="font-controls">
                        <button onclick="diminuirFonte()" class="btn-font">A-</button>
                        <span id="font-size-display">100%</span>
                        <button onclick="aumentarFonte()" class="btn-font">A+</button>
                    </div>
                </div>
                
                <div class="config-item">
                    <div>
                        <h4>Modo Alto Contraste</h4>
                        <p>Ative para melhor visibilidade</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" id="toggle-contraste" onchange="toggleContraste()">
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Notificações -->
        <div class="config-card">
            <h3 class="config-title">
                <i class="bi bi-bell"></i>
                Notificações
            </h3>
            <form method="POST" action="">
                <div class="config-content">
                    <div class="config-item">
                        <div>
                            <h4>Notificações por E-mail</h4>
                            <p>Receba atualizações sobre pedidos por e-mail</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" name="notif_email" <?php echo ($usuario['notificacoes_email'] ?? 0) ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                    </div>
                    
                    <div class="config-item">
                        <div>
                            <h4>Notificações por SMS</h4>
                            <p>Receba alertas importantes via SMS</p>
                        </div>
                        <label class="switch">
                            <input type="checkbox" name="notif_sms" <?php echo ($usuario['notificacoes_sms'] ?? 0) ? 'checked' : ''; ?>>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
                <button type="submit" name="salvar_notificacoes" class="btn-save">💾 Salvar Preferências</button>
            </form>
        </div>

        <!-- Privacidade e Dados -->
        <div class="config-card">
            <h3 class="config-title">
                <i class="bi bi-file-earmark-text"></i>
                Privacidade e Dados
            </h3>
            <div class="config-content">
                <div class="config-item clickable" onclick="limparCache()">
                    <div>
                        <h4>Limpar Cache Local</h4>
                        <p>Remove dados temporários armazenados no navegador</p>
                    </div>
                    <i class="bi bi-trash"></i>
                </div>
                
                <div class="config-item clickable" onclick="window.location.href='politica-privacidade.html'">
                    <div>
                        <h4>Política de Privacidade</h4>
                        <p>Veja como tratamos seus dados</p>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </div>
                
                <div class="config-item clickable" onclick="window.location.href='termos-uso.html'">
                    <div>
                        <h4>Termos de Uso</h4>
                        <p>Consulte os termos do serviço</p>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </div>
            </div>
        </div>

        <!-- Sobre -->
        <div class="config-card">
            <h3 class="config-title">
                <i class="bi bi-info-circle"></i>
                Sobre
            </h3>
            <div class="config-content">
                <div class="config-item">
                    <div>
                        <h4>Versão do Aplicativo</h4>
                        <p>v1.0.0</p>
                    </div>
                </div>
                
                <div class="config-item clickable" onclick="window.location.href='ajuda.html'">
                    <div>
                        <h4>Central de Ajuda</h4>
                        <p>Tire suas dúvidas e obtenha suporte</p>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </div>
                
                <div class="config-item clickable" onclick="window.location.href='feedback.html'">
                    <div>
                        <h4>Enviar Feedback</h4>
                        <p>Nos ajude a melhorar o aplicativo</p>
                    </div>
                    <i class="bi bi-chevron-right"></i>
                </div>
            </div>
        </div>

        <!-- Zona de Perigo -->
        <div class="config-card danger-zone">
            <h3 class="config-title">
                <i class="bi bi-exclamation-triangle"></i>
                Zona de Perigo
            </h3>
            <form method="POST" action="" onsubmit="return confirmarExclusao()">
                <div class="config-content">
                    <div class="warning-box">
                        <p><strong>⚠️ Atenção:</strong> Esta ação é irreversível!</p>
                        <p>Ao excluir sua conta, todos os seus dados, pedidos e informações serão permanentemente removidos.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmacao_exclusao">Digite "EXCLUIR" para confirmar:</label>
                        <input type="text" id="confirmacao_exclusao" name="confirmacao_exclusao" placeholder="EXCLUIR">
                    </div>
                </div>
                <button type="submit" name="excluir_conta" class="btn-delete-account">🗑️ Excluir Conta Permanentemente</button>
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

    <script>
        let tamanhoAtual = 100;

        function aumentarFonte() {
            if (tamanhoAtual < 150) {
                tamanhoAtual += 10;
                document.body.style.fontSize = tamanhoAtual + "%";
                localStorage.setItem('fontSize', tamanhoAtual);
                document.getElementById('font-size-display').textContent = tamanhoAtual + '%';
            }
        }

        function diminuirFonte() {
            if (tamanhoAtual > 70) {
                tamanhoAtual -= 10;
                document.body.style.fontSize = tamanhoAtual + "%";
                localStorage.setItem('fontSize', tamanhoAtual);
                document.getElementById('font-size-display').textContent = tamanhoAtual + '%';
            }
        }

        function toggleContraste() {
            document.body.classList.toggle("contraste");
            
            if (document.body.classList.contains("contraste")) {
                localStorage.setItem('contraste', 'ativo');
                document.getElementById('toggle-contraste').checked = true;
            } else {
                localStorage.removeItem('contraste');
                document.getElementById('toggle-contraste').checked = false;
            }
        }

        function limparCache() {
            if (confirm('Deseja limpar todos os dados temporários do navegador?')) {
                localStorage.removeItem('fontSize');
                localStorage.removeItem('contraste');
                alert('Cache limpo com sucesso! A página será recarregada.');
                location.reload();
            }
        }

        function confirmarExclusao() {
            const confirmacao = document.getElementById('confirmacao_exclusao').value;
            if (confirmacao !== 'EXCLUIR') {
                alert('Por favor, digite "EXCLUIR" para confirmar a exclusão da conta.');
                return false;
            }
            return confirm('Tem certeza que deseja excluir sua conta permanentemente? Esta ação não pode ser desfeita!');
        }

        // Restaura preferências
        window.addEventListener('DOMContentLoaded', () => {
            const fonteSalva = localStorage.getItem('fontSize');
            if (fonteSalva) {
                tamanhoAtual = parseInt(fonteSalva);
                document.body.style.fontSize = tamanhoAtual + "%";
                document.getElementById('font-size-display').textContent = tamanhoAtual + '%';
            }
            
            if (localStorage.getItem('contraste') === 'ativo') {
                document.body.classList.add("contraste");
                document.getElementById('toggle-contraste').checked = true;
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>