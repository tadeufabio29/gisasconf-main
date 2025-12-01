<?php
session_start();
include('conexao.php');
include('gisers_functions.php');

// Se o usuário não estiver logado, redireciona
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit;
}

// Busca os pontos do usuário do sistema Gisers
$usuario_id = $_SESSION['usuario_id'];
$pontos_usuario = gisers_get_pontos($conn, $usuario_id);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gisas | Início</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>"> 
</head>

<body>
   
    
    <header>
        <!-- Banner Principal -->
        <picture class="top-banner">
            <source media="(max-width: 600px)" srcset="img/assets/top_p.png" />
            <source media="(max-width: 1200px)" srcset="img/assets/top_m.png" />
            <img src="img/assets/top_g.png" alt="Banner principal Gisas" loading="lazy" />
        </picture>

        <!-- Área de Boas-Vindas e Busca -->
        <div class="container welcome-search-area">
            
            <section class="welcome-bar">
                <div class="notification-profile-group">
                    <!-- Notificações -->
                    <div class="notification">
                        <a href="notificacao.php" aria-label="Ver Notificações">
                            <img src="img/assets/not_icon.svg" alt="Ícone de Notificações" />
                        </a>
                    </div>
                    
                    <!-- Perfil e Boas-Vindas -->
                    <div class="welcome-info">
                        <a href="perfil.php" class="profile-picture" aria-label="Ir para Perfil">
                        </a>
                        <div class="welcome-text">
                            <span class="greeting">
                                Olá,
                                <?php echo isset($_SESSION['usuario_nome']) ? htmlspecialchars($_SESSION['usuario_nome']) : 'Usuário'; ?>!
                            </span>
                            <span class="points">Você possui <?php echo number_format($pontos_usuario['pontos_disponiveis'], 0, '', '.'); ?> pontos!</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Barra de Busca -->
            <div class="search-bar">
                <input type="text" placeholder="Buscar produtos, sobremesas..." aria-label="Campo de busca de produtos" />
                <button aria-label="Buscar">
                    <img src="img/assets/busca_icon.svg" alt="Ícone de Busca" />
                </button>
            </div>
            
        </div>
    </header>
    
    <main class="container">
        <!-- Carrossel de Banners -->
        <section class="carousel-section">
            <div class="carrossel">
                <img src="img/banners/CARD 1.png" class="visivel" alt="Banner promocional 1" />
                <img src="img/banners/CARD 2.png" alt="Banner promocional 2" />
                <img src="img/banners/CARD 3.png" alt="Banner promocional 3" />
                
                <!-- Indicadores do Carrossel -->
                <div class="carousel-indicators">
                    <div class="indicator active" onclick="mudarSlide(0)"></div>
                    <div class="indicator" onclick="mudarSlide(1)"></div>
                    <div class="indicator" onclick="mudarSlide(2)"></div>
                </div>
            </div>
        </section>

        <!-- Seção de Produtos Mais Pedidos -->
        <section class="products-section">
            <h2>Mais Pedidos</h2>
            <div class="product-list">
                <div class="product">
                    <img src="uploads\1a884bcbc5b04d71476d2995d51d0140.jpg" alt="Imagem de Brigadeiro" loading="lazy" />
                    <h4 class="product-price">R$ 28,90</h4>
                    <h3 class="product-name">Brigadeiro Gourmet</h3>
                </div>
                <div class="product">
                    <img src="uploads\receitas-brownie-scaled (1).jpg" alt="Imagem de Brownie" loading="lazy" />
                    <h4 class="product-price">R$ 22,90</h4>
                    <h3 class="product-name">Brownie</h3>
                </div>
                <div class="product">
                    <img src="uploads\1d22d96039f98608bc9338debb1b4579.jpg" alt="Imagem de Torta" loading="lazy" />
                    <h4 class="product-price">R$ 32,90</h4>
                    <h3 class="product-name">Torta de Limão</h3>
                </div>
                <div class="product extra-item">
                    <img src="uploads\bolo-de-cenoura.jpeg" alt="Bolo de Cenoura" loading="lazy" />
                    <h4 class="product-price">R$ 35,90</h4>
                    <h3 class="product-name">Bolo de Cenoura</h3>
                </div>
            </div>
        </section>

        <!-- Seção de Promoções -->
<section class="promos-section">
    <h2>Promoções do Dia</h2>
    <div class="promo-list">
        <div class="promo-item">
            <img src="https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=400&h=400&fit=crop" alt="Bolo Red Velvet" loading="lazy" />
            <div class="promo-details">
                <h3>Bolo Red Velvet 🔴</h3>
                <p>Irresistível bolo de veludo vermelho com cream cheese. Perfeito para celebrar!</p>
                <h4 class="promo-price">R$ 45,90</h4>
            </div>
        </div>

        <div class="promo-item">
            <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400&h=400&fit=crop" alt="Cheesecake de Frutas Vermelhas" loading="lazy" />
            <div class="promo-details">
                <h3>Cheesecake de Frutas Vermelhas 🍓</h3>
                <p>Cremoso cheesecake com calda de frutas vermelhas frescas. Simplesmente divino!</p>
                <h4 class="promo-price">R$ 38,90</h4>
            </div>
        </div>
        
        <div class="promo-item">
            <img src="https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=400&h=400&fit=crop" alt="Bolo de Chocolate Trufado" loading="lazy" />
            <div class="promo-details">
                <h3>Bolo de Chocolate Trufado 🍫</h3>
                <p>Camadas de chocolate meio amargo recheado com ganache. Para os chocólatras!</p>
                <h4 class="promo-price">R$ 42,90</h4>
            </div>
        </div>

        <div class="promo-item">
            <img src="https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?w=400&h=400&fit=crop" alt="Cesta de Docinhos Sortidos" loading="lazy" />
            <div class="promo-details">
                <h3>Cesta de Docinhos Variados 🍬</h3>
                <p>20 docinhos sortidos: beijinho, cajuzinho, bicho de pé e mais. Ideal para festas!</p>
                <h4 class="promo-price">R$ 35,00</h4>
            </div>
        </div>

        <div class="promo-item">
            <img src="https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=400&h=400&fit=crop" alt="Trio de Cupcakes Gourmet" loading="lazy" />
            <div class="promo-details">
                <h3>Trio de Cupcakes Gourmet 🧁</h3>
                <p>3 cupcakes de sabores exclusivos: nutella, doce de leite e morango.</p>
                <h4 class="promo-price">R$ 18,90</h4>
            </div>
        </div>

        <div class="promo-item">
            <img src="https://images.unsplash.com/photo-1557308536-ee471ef2c390?w=400&h=400&fit=crop" alt="Pavê de Chocolate com Morango" loading="lazy" />
            <div class="promo-details">
                <h3>Pavê de Chocolate com Morango 🍓</h3>
                <p>Camadas de biscoito, creme de chocolate e morangos frescos. Clássico irresistível!</p>
                <h4 class="promo-price">R$ 29,90</h4>
            </div>
        </div>

    </div>
</section>
    </main>

    <!-- Menu de Navegação Fixo -->
    <footer>
        <nav class="mobile-nav">
            <ul class="menu">
                <li>
                    <a href="#" class="active">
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
                    <a href="gisers.php">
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
        // CARROSSEL COM INDICADORES
        // ========================================
        const imagens = document.querySelectorAll(".carrossel img");
        const indicadores = document.querySelectorAll(".indicator");
        let indiceAtual = 0;
        let intervaloCarrossel;

        function trocarImagem() {
            // Remove classe visível da imagem atual
            imagens[indiceAtual].classList.remove("visivel");
            indicadores[indiceAtual].classList.remove("active");
            
            // Avança para próxima imagem
            indiceAtual = (indiceAtual + 1) % imagens.length;
            
            // Adiciona classe visível na nova imagem
            imagens[indiceAtual].classList.add("visivel");
            indicadores[indiceAtual].classList.add("active");
        }

        function mudarSlide(index) {
            // Remove classe visível da imagem atual
            imagens[indiceAtual].classList.remove("visivel");
            indicadores[indiceAtual].classList.remove("active");
            
            // Define novo índice
            indiceAtual = index;
            
            // Adiciona classe visível na nova imagem
            imagens[indiceAtual].classList.add("visivel");
            indicadores[indiceAtual].classList.add("active");
            
            // Reinicia o intervalo
            clearInterval(intervaloCarrossel);
            intervaloCarrossel = setInterval(trocarImagem, 5000);
        }

        // Inicia o carrossel automático
        intervaloCarrossel = setInterval(trocarImagem, 5000);

        // ========================================
        // ACESSIBILIDADE
        // ========================================
        let tamanhoAtual = 100;

        function aumentarFonte() {
            if (tamanhoAtual < 150) { // Limite máximo
                tamanhoAtual += 10;
                document.body.style.fontSize = tamanhoAtual + "%";
                localStorage.setItem('fontSize', tamanhoAtual);
            }
        }

        function diminuirFonte() {
            if (tamanhoAtual > 70) { // Limite mínimo
                tamanhoAtual -= 10;
                document.body.style.fontSize = tamanhoAtual + "%";
                localStorage.setItem('fontSize', tamanhoAtual);
            }
        }

        function toggleContraste() {
            document.body.classList.toggle("contraste");
            
            // Salva preferência no localStorage
            if (document.body.classList.contains("contraste")) {
                localStorage.setItem('contraste', 'ativo');
            } else {
                localStorage.removeItem('contraste');
            }
        }

        // Restaura preferências do usuário ao carregar a página
        window.addEventListener('DOMContentLoaded', () => {
            // Restaura tamanho da fonte
            const fonteSalva = localStorage.getItem('fontSize');
            if (fonteSalva) {
                tamanhoAtual = parseInt(fonteSalva);
                document.body.style.fontSize = tamanhoAtual + "%";
            }
            
            // Restaura modo de contraste
            if (localStorage.getItem('contraste') === 'ativo') {
                document.body.classList.add("contraste");
            }
        });

        // ========================================
        // ANIMAÇÃO DE ENTRADA DOS PRODUTOS
        // ========================================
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

        // Observa todos os produtos e promoções
        document.querySelectorAll('.product, .promo-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.6s ease-out';
            observador.observe(item);
        });

        // ========================================
        // FEEDBACK VISUAL AO CLICAR EM PRODUTOS
        // ========================================
        document.querySelectorAll('.product, .promo-item').forEach(item => {
            item.addEventListener('click', function() {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    </script>

</body>
</html>