<?php
session_start();
include('conexao.php');

// Verifica se há uma verificação pendente
if (!isset($_SESSION['verificacao_pendente']) || !isset($_SESSION['usuario_temp_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$usuario_id = $_SESSION['usuario_temp_id'];

// Busca informações do usuário
$stmt = $conn->prepare("SELECT nome, cpf FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

if (!$usuario) {
    header("Location: login.php");
    exit();
}

// Pega os 4 últimos dígitos do CPF
$cpf_completo = $usuario['cpf'];
$ultimos_digitos = substr($cpf_completo, -4);

// Processa a verificação
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo_digitado = trim($_POST['codigo']);
    
    if (empty($codigo_digitado)) {
        $error = "Por favor, digite os 4 dígitos do CPF!";
    } elseif (strlen($codigo_digitado) != 4) {
        $error = "O código deve ter 4 dígitos!";
    } elseif ($codigo_digitado !== $ultimos_digitos) {
        $error = "Código incorreto! Verifique os últimos 4 dígitos do seu CPF.";
    } else {
        // Verificação bem-sucedida - faz login completo
        $_SESSION['usuario_id'] = $usuario_id;
        $_SESSION['usuario_nome'] = $usuario['nome'];
        
        // Remove variáveis temporárias
        unset($_SESSION['verificacao_pendente']);
        unset($_SESSION['usuario_temp_id']);
        
        header("Location: index.php");
        exit();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gisas | Verificação de Segurança</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="cadastro_style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .verification-container {
            max-width: 500px;
            margin: 3rem auto;
            padding: 0 1.5rem;
        }

        .verification-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            padding: 3rem 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .verification-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #AB0827 0%, #d41a3f 100%);
        }

        .verification-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #AB0827 0%, #d41a3f 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 25px rgba(171, 8, 39, 0.3);
        }

        .verification-icon i {
            font-size: 2.5em;
            color: white;
        }

        .verification-title {
            font-family: Cooper;
            font-size: 1.8em;
            font-weight: 800;
            color: #AB0827;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #AB0827, #d41a3f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .verification-subtitle {
            color: #6c757d;
            font-size: 1em;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .verification-subtitle strong {
            color: #AB0827;
        }

        .code-input-group {
            margin: 2rem 0;
        }

        .code-inputs {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .code-input {
            width: 60px;
            height: 70px;
            font-size: 2em;
            font-weight: 700;
            text-align: center;
            border: 3px solid #e0e0e0;
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .code-input:focus {
            border-color: #AB0827;
            background: white;
            box-shadow: 0 0 0 4px rgba(171, 8, 39, 0.1);
            transform: scale(1.05);
        }

        .code-input.filled {
            border-color: #28a745;
            background: #f0fff4;
        }

        .code-input.error {
            border-color: #dc3545;
            background: #fff5f5;
            animation: shake 0.4s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .btn-verify {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #AB0827 0%, #d41a3f 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(171, 8, 39, 0.3);
            width: 100%;
            margin-bottom: 1rem;
        }

        .btn-verify:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(171, 8, 39, 0.4);
        }

        .btn-verify:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.95em;
            transition: all 0.3s ease;
            padding: 0.5rem;
        }

        .btn-cancel:hover {
            color: #AB0827;
        }

        .security-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1rem;
            margin-top: 2rem;
            font-size: 0.85em;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .security-info i {
            font-size: 1.5em;
            color: #AB0827;
        }

        /* Modo Contraste */
        .contraste .verification-card {
            background: #1e1e1e !important;
            border: 1px solid #333 !important;
        }

        .contraste .verification-title {
            color: #f0f0f0 !important;
            -webkit-text-fill-color: #f0f0f0 !important;
        }

        .contraste .verification-subtitle {
            color: #ccc !important;
        }

        .contraste .code-input {
            background: #2a2a2a !important;
            border-color: #444 !important;
            color: #f0f0f0 !important;
        }

        .contraste .code-input:focus {
            background: #333 !important;
        }

        .contraste .security-info {
            background: #2a2a2a !important;
            color: #ccc !important;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .verification-container {
                margin: 2rem auto;
                padding: 0 1rem;
            }

            .verification-card {
                padding: 2rem 1.5rem;
            }

            .verification-title {
                font-size: 1.5em;
            }

            .code-input {
                width: 50px;
                height: 60px;
                font-size: 1.8em;
            }

            .code-inputs {
                gap: 0.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="verification-container">
        <div class="verification-card">
            <div class="verification-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h2 class="verification-title">Verificação de Segurança</h2>
            <p class="verification-subtitle">
                Olá, <strong><?php echo htmlspecialchars($usuario['nome']); ?></strong>!<br>
                Para sua segurança, digite os <strong>4 últimos dígitos</strong> do seu CPF.
            </p>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" id="verificationForm">
                <div class="code-input-group">
                    <div class="code-inputs">
                        <input type="text" class="code-input" maxlength="1" id="digit1" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" id="digit2" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" id="digit3" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" id="digit4" pattern="[0-9]" inputmode="numeric" autocomplete="off">
                    </div>
                    <input type="hidden" name="codigo" id="codigo">
                </div>

                <button type="submit" class="btn-verify" id="btnVerify">
                    <i class="bi bi-check-circle"></i>
                    Verificar
                </button>
            </form>

            <a href="logout.php" class="btn-cancel">
                <i class="bi bi-x-circle"></i>
                Cancelar e Sair
            </a>

            <div class="security-info">
                <i class="bi bi-info-circle"></i>
                <div>
                    Esta é uma camada extra de segurança para proteger sua conta.
                </div>
            </div>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.code-input');
        const form = document.getElementById('verificationForm');
        const codigoInput = document.getElementById('codigo');
        const btnVerify = document.getElementById('btnVerify');

        // Foca no primeiro input ao carregar
        inputs[0].focus();

        // Navegação automática entre inputs
        inputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // Permite apenas números
                this.value = this.value.replace(/[^0-9]/g, '');
                
                if (this.value.length === 1) {
                    this.classList.add('filled');
                    this.classList.remove('error');
                    
                    // Move para o próximo input
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    } else {
                        // Último dígito - atualiza código e foca no botão
                        updateCodigo();
                        btnVerify.focus();
                    }
                } else {
                    this.classList.remove('filled');
                }
                
                updateCodigo();
            });

            // Backspace volta para input anterior
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && this.value === '' && index > 0) {
                    inputs[index - 1].focus();
                    inputs[index - 1].value = '';
                    inputs[index - 1].classList.remove('filled');
                }
            });

            // Permite colar código completo
            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '');
                
                if (pastedData.length === 4) {
                    inputs.forEach((inp, i) => {
                        inp.value = pastedData[i] || '';
                        if (inp.value) inp.classList.add('filled');
                    });
                    inputs[3].focus();
                    updateCodigo();
                }
            });
        });

        // Atualiza campo hidden com código completo
        function updateCodigo() {
            const codigo = Array.from(inputs).map(inp => inp.value).join('');
            codigoInput.value = codigo;
            
            // Habilita/desabilita botão
            btnVerify.disabled = codigo.length !== 4;
        }

        // Validação no submit
        form.addEventListener('submit', function(e) {
            const codigo = codigoInput.value;
            
            if (codigo.length !== 4) {
                e.preventDefault();
                inputs.forEach(inp => inp.classList.add('error'));
                setTimeout(() => {
                    inputs.forEach(inp => inp.classList.remove('error'));
                }, 400);
                inputs[0].focus();
                return false;
            }
            
            btnVerify.classList.add('loading');
            btnVerify.disabled = true;
        });

        // Auto-submit quando todos os dígitos forem preenchidos
        function updateCodigo() {
            const codigo = Array.from(inputs).map(inp => inp.value).join('');
            codigoInput.value = codigo;
            btnVerify.disabled = codigo.length !== 4;
            
            // Auto-submit quando completar
            if (codigo.length === 4) {
                setTimeout(() => {
                    form.submit();
                }, 500);
            }
        }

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