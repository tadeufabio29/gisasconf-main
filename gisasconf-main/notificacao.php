<?php
session_start();

// Se o usuário não estiver logado, redireciona
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gisas | Notificações</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="notificacao.css?v=<?php echo time(); ?>">
</head>

<body>

    <header>
        <!-- Banner Principal -->
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png" />
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png" />
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy" />
        </picture>

        <!-- Cabeçalho da Página de Notificações -->
        <div class="page-header">
            <div class="header-content">
                <a href="index.php" class="back-button" aria-label="Voltar">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="page-title">Notificações</h1>
                <span class="notification-badge">3 novas</span>
            </div>
        </div>
    </header>
    
    <main class="container">
        <!-- Seção de Notificações -->
        <section class="notifications-section">
            <div class="notifications-list">
                
                <!-- Notificação 1 -->
                <div class="notification-item unread">
                    <div class="notification-icon-wrapper">
                        <img src="img\imagens notificacoes\CARTAP.FIDELIDADE.webp" alt="Cartão Fidelidade" class="notification-icon" />
                        <div class="notification-dot"></div>
                    </div>
                    <div class="notification-content">
                        <h3 class="notification-title">Carol, você só está mais um passo de ser uma Gisers😱</h3>
                        <p class="notification-description">Faça mais uma compra e tenha seu cartão fidelidade.</p>
                        <div class="notification-footer">
                            <span class="notification-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                10/11/2024
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Notificação 2 -->
                <div class="notification-item unread">
                    <div class="notification-icon-wrapper">
                        <img src="img\imagens notificacoes\cupom_de_desconto.png" alt="Cupom Desconto" class="notification-icon" />
                        <div class="notification-dot"></div>
                    </div>
                    <div class="notification-content">
                        <h3 class="notification-title">INACREDITÁVEL!😱</h3>
                        <p class="notification-description">Precinhos surreais com um brinde na entrega. Corre pra aproveitar!</p>
                        <div class="notification-footer">
                            <span class="notification-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                08/11/2024
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Notificação 3 -->
                <div class="notification-item unread">
                    <div class="notification-icon-wrapper">
                        <img src="img\imagens notificacoes\frete.gratis.webp" alt="Frete Grátis" class="notification-icon" />
                        <div class="notification-dot"></div>
                    </div>
                    <div class="notification-content">
                        <h3 class="notification-title">FRETE GRÁTIS🛵</h3>
                        <p class="notification-description">Frete grátis na sua primeira compra para se deliciar no conforto da sua casa.</p>
                        <div class="notification-footer">
                            <span class="notification-date">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                05/11/2024
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Botão de Marcar Todas como Lidas -->
        <div class="actions-section">
            <button class="mark-all-read" onclick="marcarTodasComoLidas()">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Marcar todas como lidas
            </button>
        </div>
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
                    <a href="#">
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

        // ========================================
        // NOTIFICAÇÕES
        // ========================================
        function marcarTodasComoLidas() {
            const notificacoesNaoLidas = document.querySelectorAll('.notification-item.unread');
            
            notificacoesNaoLidas.forEach(notificacao => {
                notificacao.classList.remove('unread');
                notificacao.classList.add('read');
            });

            // Atualiza o badge
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                badge.textContent = '0 novas';
                badge.style.opacity = '0.5';
            }

            // Animação de feedback
            const button = document.querySelector('.mark-all-read');
            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Tudo lido!
            `;
            button.disabled = true;
            button.style.opacity = '0.6';
        }

        // Click em notificação
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function() {
                if (this.classList.contains('unread')) {
                    this.classList.remove('unread');
                    this.classList.add('read');
                    
                    // Atualiza contador
                    const badge = document.querySelector('.notification-badge');
                    const naoLidas = document.querySelectorAll('.notification-item.unread').length;
                    badge.textContent = `${naoLidas} novas`;
                    if (naoLidas === 0) {
                        badge.style.opacity = '0.5';
                    }
                }
            });
        });

        // Animação de entrada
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

        document.querySelectorAll('.notification-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.6s ease-out';
            observador.observe(item);
        });
    </script>

</body>
</html>