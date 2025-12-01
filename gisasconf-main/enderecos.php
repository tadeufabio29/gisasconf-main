<?php
session_start();
include('conexao.php');

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Salvar endereço
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cep'])) {
    $cep = trim($_POST['cep']);
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $complemento = trim($_POST['complemento']);
    $bairro = trim($_POST['bairro']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    
    if (!empty($cep) && !empty($rua) && !empty($cidade) && !empty($estado)) {
        $stmt = $conn->prepare("INSERT INTO enderecos (usuario_id, cep, rua, numero, complemento, bairro, cidade, estado, data_criacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("isssssss", $usuario_id, $cep, $rua, $numero, $complemento, $bairro, $cidade, $estado);
        
        if ($stmt->execute()) {
            $success = "Endereço salvo com sucesso!";
        } else {
            $error = "Erro ao salvar endereço.";
        }
        
        $stmt->close();
    } else {
        $error = "Por favor, preencha todos os campos obrigatórios.";
    }
}

// Deletar endereço
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM enderecos WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    $stmt->execute();
    $stmt->close();
    header("Location: enderecos.php");
    exit();
}

// Listar endereços do usuário
$stmt = $conn->prepare("SELECT * FROM enderecos WHERE usuario_id = ? ORDER BY data_criacao DESC");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Meus Endereços</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="enderecos.css?v=<?php echo time(); ?>">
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
            <h2 class="page-title">Meus Endereços</h2>
        </div>
    </div>

    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="address-form-card">
            <h2 class="form-title">Adicionar Novo Endereço</h2>
            <form method="POST" action="">
                <fieldset>
                    <legend>Endereço</legend>
                    
                    <div class="form-group">
                        <label for="cep">CEP</label>
                        <input type="text" id="cep" name="cep" required placeholder="00000-000" maxlength="9">
                    </div>

                    <div class="form-group">
                        <label for="rua">Rua</label>
                        <input type="text" id="rua" name="rua" required placeholder="Rua">
                    </div>

                    <div class="form-group">
                        <label for="numero">Número</label>
                        <input type="text" id="numero" name="numero" placeholder="Número">
                    </div>

                    <div class="form-group">
                        <label for="complemento">Complemento</label>
                        <input type="text" id="complemento" name="complemento" placeholder="Apto, Bloco, etc (opcional)">
                    </div>

                    <div class="form-group">
                        <label for="bairro">Bairro</label>
                        <input type="text" id="bairro" name="bairro" required placeholder="Bairro">
                    </div>

                    <div class="form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" required placeholder="Cidade">
                    </div>

                    <div class="form-group">
                        <label for="estado">Estado</label>
                        <input type="text" id="estado" name="estado" required placeholder="Estado" maxlength="2">
                    </div>

                    <button type="submit" class="btn-save">💾 Salvar Endereço</button>
                </fieldset>
            </form>
        </div>

        <h2 class="section-title">Endereços Salvos</h2>
        <ul class="addresses-grid">
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <li class="address-card">
                        <p class="address-text">
                            <strong>CEP:</strong> <?php echo htmlspecialchars($row['cep']); ?><br>
                            <strong>Endereço:</strong> <?php echo htmlspecialchars($row['rua']); ?>, 
                            <?php echo htmlspecialchars($row['numero']); ?>
                            <?php if(!empty($row['complemento'])): ?>
                                - <?php echo htmlspecialchars($row['complemento']); ?>
                            <?php endif; ?><br>
                            <strong>Bairro:</strong> <?php echo htmlspecialchars($row['bairro']); ?><br>
                            <strong>Cidade:</strong> <?php echo htmlspecialchars($row['cidade']); ?> - <?php echo htmlspecialchars($row['estado']); ?>
                        </p>
                        <small>Adicionado em: <?php echo date('d/m/Y H:i', strtotime($row['data_criacao'])); ?></small>
                        <br><br>
                        <a href="?delete=<?php echo $row['id']; ?>" 
                           class="btn-delete" 
                           onclick="return confirm('Deseja realmente excluir este endereço?')">
                           🗑️ Excluir
                        </a>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li class="empty-state">Nenhum endereço cadastrado ainda.</li>
            <?php endif; ?>
        </ul>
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
        // BUSCA CEP - ViaCEP API
        // ========================================
        document.getElementById('cep').addEventListener('blur', function() {
            const cep = this.value.replace(/\D/g, '');
            
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('rua').value = data.logradouro;
                            document.getElementById('bairro').value = data.bairro;
                            document.getElementById('cidade').value = data.localidade;
                            document.getElementById('estado').value = data.uf;
                            document.getElementById('numero').focus();
                        } else {
                            alert('CEP não encontrado!');
                        }
                    })
                    .catch(error => {
                        console.error('Erro ao buscar CEP:', error);
                        alert('Erro ao buscar CEP. Tente novamente.');
                    });
            }
        });

        // Máscara de CEP
        document.getElementById('cep').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 5) {
                value = value.substring(0, 5) + '-' + value.substring(5, 8);
            }
            e.target.value = value;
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
<?php
$conn->close();