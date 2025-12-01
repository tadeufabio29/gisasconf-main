<?php
session_start();
include('conexao.php');

// Se já estiver logado, redireciona
if (isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

// Processa o cadastro
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Dados pessoais
    $nome = trim($_POST['nome']);
    $nome_materno = trim($_POST['nome_materno']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']); // Remove formatação
    $data_nascimento = $_POST['data_nascimento'];
    $genero = $_POST['genero'];
    
    // Endereço
    $cep = preg_replace('/[^0-9]/', '', $_POST['cep']); // Remove formatação
    $rua = trim($_POST['rua']);
    $numero = trim($_POST['numero']);
    $complemento = trim($_POST['complemento']);
    $bairro = trim($_POST['bairro']);
    $cidade = trim($_POST['cidade']);
    $estado = trim($_POST['estado']);
    
    // Senha
    $senha = $_POST['senha'];
    $confirma_senha = $_POST['confirma_senha'];
    
    // Validações
    if (empty($nome) || empty($email) || empty($cpf) || empty($senha)) {
        $error = "Por favor, preencha todos os campos obrigatórios!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "E-mail inválido!";
    } elseif (strlen($cpf) != 11) {
        $error = "CPF inválido!";
    } elseif ($senha !== $confirma_senha) {
        $error = "As senhas não coincidem!";
    } elseif (strlen($senha) < 6) {
        $error = "A senha deve ter no mínimo 6 caracteres!";
    } else {
        // Verifica se email já existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Este e-mail já está cadastrado!";
        } else {
            // Verifica se CPF já existe
            $stmt = $conn->prepare("SELECT id FROM usuarios WHERE cpf = ?");
            $stmt->bind_param("s", $cpf);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = "Este CPF já está cadastrado!";
            } else {
                // Criptografa a senha
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                
                // Prepara valores opcionais
                $telefone_val = !empty($telefone) ? $telefone : NULL;
                $nome_materno_val = !empty($nome_materno) ? $nome_materno : NULL;
                $data_nascimento_val = !empty($data_nascimento) ? $data_nascimento : NULL;
                $genero_val = !empty($genero) ? $genero : NULL;
                $cep_val = !empty($cep) ? $cep : NULL;
                $rua_val = !empty($rua) ? $rua : NULL;
                $numero_val = !empty($numero) ? $numero : NULL;
                $complemento_val = !empty($complemento) ? $complemento : NULL;
                $bairro_val = !empty($bairro) ? $bairro : NULL;
                $cidade_val = !empty($cidade) ? $cidade : NULL;
                $estado_val = !empty($estado) ? $estado : NULL;
                
                // Insere no banco
                $stmt = $conn->prepare("INSERT INTO usuarios (nome, nome_materno, email, telefone, senha, cpf, data_nascimento, genero, cep, rua, numero, complemento, bairro, cidade, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssssssssssss", $nome, $nome_materno_val, $email, $telefone_val, $senha_hash, $cpf, $data_nascimento_val, $genero_val, $cep_val, $rua_val, $numero_val, $complemento_val, $bairro_val, $cidade_val, $estado_val);
                
                if ($stmt->execute()) {
                    // Pega o ID do usuário cadastrado
                    $usuario_id = $stmt->insert_id;
                    
                    // Faz login automático
                    $_SESSION['usuario_id'] = $usuario_id;
                    $_SESSION['usuario_nome'] = $nome;
                    $_SESSION['usuario_email'] = $email;
                    
                    $success = "Cadastro realizado com sucesso! Redirecionando...";
                    
                    // Redireciona para index.php após 2 segundos
                    echo "<script>
                        setTimeout(function() {
                            window.location.href = 'index.php';
                        }, 2000);
                    </script>";
                } else {
                    $error = "Erro ao cadastrar: " . $stmt->error;
                }
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Cadastro</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="cadastro_style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
 
    <!-- Contêiner da imagem -->
    <div class="image-container">
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png">
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png">
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy">
        </picture>
    </div>

    <!-- Contêiner do formulário -->
    <div class="cadastro-container">
        <div class="cadastro-card">
            <form class="cadastro-form" method="POST" action="" id="cadastroForm">
                <img src="img/assets/logo_gisas.png" alt="Logo Gisas" class="logo">
                
                <h2 class="cadastro-title">Criar uma conta</h2>
                <p class="cadastro-subtitle">Preencha os dados abaixo para se cadastrar</p>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <!-- Indicador de Etapas -->
                <div class="steps-indicator">
                    <div class="step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Dados Pessoais</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Endereço</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Senha</div>
                    </div>
                </div>

                <!-- Etapa 1: Dados Pessoais -->
                <fieldset class="step-content active" id="step1">
                    <legend>Dados Pessoais</legend>
                    
                    <div class="input-group">
                        <label for="nome">
                            <i class="bi bi-person"></i>
                            Nome Completo *
                        </label>
                        <input type="text" id="nome" name="nome" placeholder="Seu nome completo" required value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="nome_materno">
                            <i class="bi bi-person-heart"></i>
                            Nome Materno
                        </label>
                        <input type="text" id="nome_materno" name="nome_materno" placeholder="Nome da sua mãe (opcional)" value="<?php echo isset($_POST['nome_materno']) ? htmlspecialchars($_POST['nome_materno']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="email">
                            <i class="bi bi-envelope"></i>
                            E-mail *
                        </label>
                        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="telefone">
                            <i class="bi bi-phone"></i>
                            Telefone
                        </label>
                        <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" maxlength="15" value="<?php echo isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="cpf">
                            <i class="bi bi-card-text"></i>
                            CPF *
                        </label>
                        <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" required value="<?php echo isset($_POST['cpf']) ? htmlspecialchars($_POST['cpf']) : ''; ?>">
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label for="data_nascimento">
                                <i class="bi bi-calendar"></i>
                                Data de Nascimento
                            </label>
                            <input type="date" id="data_nascimento" name="data_nascimento" value="<?php echo isset($_POST['data_nascimento']) ? htmlspecialchars($_POST['data_nascimento']) : ''; ?>">
                        </div>

                        <div class="input-group">
                            <label for="genero">
                                <i class="bi bi-gender-ambiguous"></i>
                                Gênero
                            </label>
                            <select id="genero" name="genero">
                                <option value="">Selecione</option>
                                <option value="Masculino" <?php echo (isset($_POST['genero']) && $_POST['genero'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Feminino" <?php echo (isset($_POST['genero']) && $_POST['genero'] == 'Feminino') ? 'selected' : ''; ?>>Feminino</option>
                                <option value="Outro" <?php echo (isset($_POST['genero']) && $_POST['genero'] == 'Outro') ? 'selected' : ''; ?>>Outro</option>
                                <option value="Prefiro não informar" <?php echo (isset($_POST['genero']) && $_POST['genero'] == 'Prefiro não informar') ? 'selected' : ''; ?>>Prefiro não informar</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" class="btn-next" onclick="nextStep()">
                        Próximo
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </fieldset>

                <!-- Etapa 2: Endereço -->
                <fieldset class="step-content" id="step2">
                    <legend>Endereço</legend>
                    
                    <div class="input-group">
                        <label for="cep">
                            <i class="bi bi-mailbox"></i>
                            CEP
                        </label>
                        <input type="text" id="cep" name="cep" placeholder="00000-000" maxlength="9" value="<?php echo isset($_POST['cep']) ? htmlspecialchars($_POST['cep']) : ''; ?>">
                    </div>

                    <div class="input-group">
                        <label for="rua">
                            <i class="bi bi-signpost"></i>
                            Rua
                        </label>
                        <input type="text" id="rua" name="rua" placeholder="Nome da rua" value="<?php echo isset($_POST['rua']) ? htmlspecialchars($_POST['rua']) : ''; ?>">
                    </div>

                    <div class="input-row">
                        <div class="input-group" style="flex: 1;">
                            <label for="numero">
                                <i class="bi bi-123"></i>
                                Número
                            </label>
                            <input type="text" id="numero" name="numero" placeholder="Nº" value="<?php echo isset($_POST['numero']) ? htmlspecialchars($_POST['numero']) : ''; ?>">
                        </div>

                        <div class="input-group" style="flex: 2;">
                            <label for="complemento">
                                <i class="bi bi-house-add"></i>
                                Complemento
                            </label>
                            <input type="text" id="complemento" name="complemento" placeholder="Apto, bloco, etc (opcional)" value="<?php echo isset($_POST['complemento']) ? htmlspecialchars($_POST['complemento']) : ''; ?>">
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="bairro">
                            <i class="bi bi-geo-alt"></i>
                            Bairro
                        </label>
                        <input type="text" id="bairro" name="bairro" placeholder="Bairro" value="<?php echo isset($_POST['bairro']) ? htmlspecialchars($_POST['bairro']) : ''; ?>">
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label for="cidade">
                                <i class="bi bi-building"></i>
                                Cidade
                            </label>
                            <input type="text" id="cidade" name="cidade" placeholder="Cidade" value="<?php echo isset($_POST['cidade']) ? htmlspecialchars($_POST['cidade']) : ''; ?>">
                        </div>

                        <div class="input-group">
                            <label for="estado">
                                <i class="bi bi-map"></i>
                                Estado
                            </label>
                            <input type="text" id="estado" name="estado" placeholder="UF" maxlength="2" value="<?php echo isset($_POST['estado']) ? htmlspecialchars($_POST['estado']) : ''; ?>">
                        </div>
                    </div>

                    <div class="btn-row">
                        <button type="button" class="btn-prev" onclick="prevStep()">
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </button>
                        <button type="button" class="btn-next" onclick="nextStep()">
                            Próximo
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </fieldset>

                <!-- Etapa 3: Senha -->
                <fieldset class="step-content" id="step3">
                    <legend>Criar Senha</legend>
                    
                    <div class="input-group">
                        <label for="senha">
                            <i class="bi bi-lock"></i>
                            Senha *
                        </label>
                        <div class="password-wrapper">
                            <input type="password" id="senha" name="senha" placeholder="Mínimo 6 caracteres" required minlength="6">
                            <button type="button" class="toggle-password" onclick="togglePassword('senha', 'eye-senha')">
                                <i class="bi bi-eye" id="eye-senha"></i>
                            </button>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="confirma_senha">
                            <i class="bi bi-lock-fill"></i>
                            Confirmar Senha *
                        </label>
                        <div class="password-wrapper">
                            <input type="password" id="confirma_senha" name="confirma_senha" placeholder="Digite a senha novamente" required minlength="6">
                            <button type="button" class="toggle-password" onclick="togglePassword('confirma_senha', 'eye-confirma')">
                                <i class="bi bi-eye" id="eye-confirma"></i>
                            </button>
                        </div>
                    </div>

                    <div class="password-strength">
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <p class="strength-text" id="strengthText">Digite uma senha</p>
                    </div>

                    <div class="btn-row">
                        <button type="button" class="btn-prev" onclick="prevStep()">
                            <i class="bi bi-arrow-left"></i>
                            Voltar
                        </button>
                        <button type="submit" class="btn-submit" id="btnSubmit">
                            <i class="bi bi-check-circle"></i>
                            Finalizar Cadastro
                        </button>
                    </div>
                </fieldset>

                <div class="links-container">
                    <a href="login.php" class="link-secondary">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Já tem uma conta? <strong>Entrar</strong>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentStep = 1;

        // ========================================
        // NAVEGAÇÃO ENTRE ETAPAS
        // ========================================
        function nextStep() {
            if (validateStep(currentStep)) {
                document.getElementById(`step${currentStep}`).classList.remove('active');
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.remove('active');
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('completed');
                
                currentStep++;
                
                document.getElementById(`step${currentStep}`).classList.add('active');
                document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('active');
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function prevStep() {
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.querySelector(`.step[data-step="${currentStep}"]`).classList.remove('active');
            
            currentStep--;
            
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.querySelector(`.step[data-step="${currentStep}"]`).classList.add('active');
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function validateStep(step) {
            const stepElement = document.getElementById(`step${step}`);
            const inputs = stepElement.querySelectorAll('input[required]');
            
            for (let input of inputs) {
                if (!input.value.trim()) {
                    input.classList.add('error');
                    input.focus();
                    showError('Por favor, preencha todos os campos obrigatórios!');
                    return false;
                } else {
                    input.classList.remove('error');
                }
            }
            
            // Validação específica do email
            if (step === 1) {
                const email = document.getElementById('email');
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value)) {
                    email.classList.add('error');
                    email.focus();
                    showError('Por favor, insira um e-mail válido!');
                    return false;
                }
                
                // Validação do CPF
                const cpf = document.getElementById('cpf');
                if (cpf.value.replace(/\D/g, '').length !== 11) {
                    cpf.classList.add('error');
                    cpf.focus();
                    showError('CPF deve ter 11 dígitos!');
                    return false;
                }
            }
            
            // Validação das senhas
            if (step === 3) {
                const senha = document.getElementById('senha');
                const confirmaSenha = document.getElementById('confirma_senha');
                
                if (senha.value !== confirmaSenha.value) {
                    confirmaSenha.classList.add('error');
                    confirmaSenha.focus();
                    showError('As senhas não coincidem!');
                    return false;
                }
            }
            
            return true;
        }

        function showError(message) {
            // Remove alertas anteriores
            const oldAlert = document.querySelector('.alert-error-js');
            if (oldAlert) oldAlert.remove();
            
            // Cria novo alerta
            const alert = document.createElement('div');
            alert.className = 'alert alert-error alert-error-js';
            alert.innerHTML = `<i class="bi bi-exclamation-circle"></i> ${message}`;
            
            const form = document.querySelector('.cadastro-form');
            form.insertBefore(alert, document.querySelector('.steps-indicator'));
            
            // Remove após 5 segundos
            setTimeout(() => alert.remove(), 5000);
        }

        // ========================================
        // MÁSCARAS
        // ========================================
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
                value = value.replace(/(\d)(\d{4})$/, '$1-$2');
            }
            e.target.value = value;
        });

        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d)/, '$1.$2');
            value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = value;
        });

        document.getElementById('cep').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 5) {
                value = value.substring(0, 5) + '-' + value.substring(5, 8);
            }
            e.target.value = value;
        });

        // ========================================
        // BUSCA CEP
        // ========================================
        document.getElementById('cep').addEventListener('blur', function() {
            const cep = this.value.replace(/\D/g, '');
            
            if (cep.length === 8) {
                // Mostra loading
                this.style.background = '#f0f0f0';
                
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        this.style.background = '';
                        
                        if (!data.erro) {
                            document.getElementById('rua').value = data.logradouro;
                            document.getElementById('bairro').value = data.bairro;
                            document.getElementById('cidade').value = data.localidade;
                            document.getElementById('estado').value = data.uf;
                            
                            // Marca campos como success
                            document.getElementById('rua').classList.add('success');
                            document.getElementById('bairro').classList.add('success');
                            document.getElementById('cidade').classList.add('success');
                            document.getElementById('estado').classList.add('success');
                            
                            // Foca no campo número
                            document.getElementById('numero').focus();
                            
                            setTimeout(() => {
                                document.getElementById('rua').classList.remove('success');
                                document.getElementById('bairro').classList.remove('success');
                                document.getElementById('cidade').classList.remove('success');
                                document.getElementById('estado').classList.remove('success');
                            }, 2000);
                        } else {
                            showError('CEP não encontrado!');
                        }
                    })
                    .catch(error => {
                        this.style.background = '';
                        console.error('Erro ao buscar CEP:', error);
                        showError('Erro ao buscar CEP. Verifique sua conexão.');
                    });
            }
        });

        // ========================================
        // FORÇA DA SENHA
        // ========================================
        document.getElementById('senha').addEventListener('input', function() {
            const senha = this.value;
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            if (senha.length === 0) {
                strengthFill.style.width = '0%';
                strengthText.textContent = 'Digite uma senha';
                return;
            }
            
            let strength = 0;
            if (senha.length >= 6) strength++;
            if (senha.length >= 8) strength++;
            if (/[a-z]/.test(senha) && /[A-Z]/.test(senha)) strength++;
            if (/\d/.test(senha)) strength++;
            if (/[@$!%*?&#]/.test(senha)) strength++;
            
            const percentage = (strength / 5) * 100;
            strengthFill.style.width = percentage + '%';
            
            if (strength <= 1) {
                strengthFill.style.background = '#e74c3c';
                strengthText.textContent = 'Senha fraca';
                strengthText.style.color = '#e74c3c';
            } else if (strength <= 3) {
                strengthFill.style.background = '#f39c12';
                strengthText.textContent = 'Senha média';
                strengthText.style.color = '#f39c12';
            } else {
                strengthFill.style.background = '#27ae60';
                strengthText.textContent = 'Senha forte';
                strengthText.style.color = '#27ae60';
            }
        });

        // ========================================
        // TOGGLE PASSWORD
        // ========================================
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

        // ========================================
        // SUBMIT COM LOADING
        // ========================================
        document.getElementById('cadastroForm').addEventListener('submit', function(e) {
            if (!validateStep(3)) {
                e.preventDefault();
                return false;
            }
            
            const btnSubmit = document.getElementById('btnSubmit');
            btnSubmit.classList.add('loading');
            btnSubmit.disabled = true;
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

        // ========================================
        // CARREGA PREFERÊNCIAS
        // ========================================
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
?>