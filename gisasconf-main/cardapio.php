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
    <title>Gisas | Cardápio</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="cardapio.css?v=<?php echo time(); ?>">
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
                <h1 class="page-title">Cardápio</h1>
            </div>
        </div>

        <!-- Barra de Busca -->
        <div class="search-container">
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Buscar produtos, sobremesas..." aria-label="Campo de busca" />
                <button aria-label="Buscar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>
    
    <main class="container">
        <!-- Abas de Categoria -->
        <section class="category-tabs">
            <div class="tabs-wrapper">
                <button class="tab-button active" data-category="doces" onclick="filtrarCategoria('doces')">
                    <span class="tab-icon">🍬</span>
                    Doces
                </button>
                <button class="tab-button" data-category="bolos" onclick="filtrarCategoria('bolos')">
                    <span class="tab-icon">🎂</span>
                    Bolos
                </button>
            </div>
        </section>

        <!-- Lista de Produtos -->
        <section class="menu-products" id="productList">
            <!-- Produtos serão inseridos aqui via JavaScript -->
        </section>
    </main>

    <!-- Formulário oculto para enviar produto -->
    <form id="formAdicionarProduto" method="POST" action="adicionar_produto.php" style="display: none;">
        <input type="hidden" name="id" id="produtoId">
        <input type="hidden" name="nome" id="produtoNome">
        <input type="hidden" name="preco" id="produtoPreco">
        <input type="hidden" name="imagem" id="produtoImagem">
        <input type="hidden" name="categoria" id="produtoCategoria">
        <input type="hidden" name="obs" id="produtoObs">
    </form>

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
                    <a href="cardapio.php" class="active">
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
        // DADOS DOS PRODUTOS
        // ========================================
        const produtos = {
            doces: [
                {
                    id: 1,
                    nome: "Brigadeiro Gourmet",
                    descricao: "Caixinha com 15 brigadeiros artesanais",
                    preco: 28.90,
                    imagem: "uploads/1a884bcbc5b04d71476d2995d51d0140.jpg"
                },
                {
                    id: 2,
                    nome: "Brownie",
                    descricao: "Brownie quentinho com sorvete",
                    preco: 22.90,
                    imagem: "uploads/receitas-brownie-scaled (1).jpg"
                },
                {
                    id: 3,
                    nome: "Pudim de Leite",
                    descricao: "Cremoso pudim caseiro com calda de caramelo",
                    preco: 18.90,
                    imagem: "uploads/maxresdefault.jpg"
                },
                {
                    id: 4,
                    nome: "Cesta de Docinhos",
                    descricao: "20 docinhos sortidos: beijinho, cajuzinho e mais",
                    preco: 35.00,
                    imagem: "https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?w=400&h=400&fit=crop"
                },
                {
                    id: 5,
                    nome: "Trio de Cupcakes",
                    descricao: "3 cupcakes: nutella, doce de leite e morango",
                    preco: 18.90,
                    imagem: "https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=400&h=400&fit=crop"
                }
            ],
            bolos: [
                {
                    id: 6,
                    nome: "Bolo de Cenoura",
                    descricao: "Fofinho bolo caseiro com brigadeiro",
                    preco: 35.90,
                    imagem: "uploads/bolo-de-cenoura.jpeg"
                },
                {
                    id: 7,
                    nome: "Torta de Limão",
                    descricao: "Clássica torta com merengue suíço",
                    preco: 32.90,
                    imagem: "uploads/1d22d96039f98608bc9338debb1b4579.jpg"
                },
                {
                    id: 8,
                    nome: "Bolo Red Velvet",
                    descricao: "Veludo vermelho com cream cheese",
                    preco: 45.90,
                    imagem: "https://images.unsplash.com/photo-1558636508-e0db3814bd1d?w=400&h=400&fit=crop"
                },
                {
                    id: 9,
                    nome: "Cheesecake de Frutas Vermelhas",
                    descricao: "Cremoso com calda de frutas frescas",
                    preco: 38.90,
                    imagem: "https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400&h=400&fit=crop"
                },
                {
                    id: 10,
                    nome: "Bolo de Chocolate Trufado",
                    descricao: "Chocolate meio amargo com ganache",
                    preco: 42.90,
                    imagem: "https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=400&h=400&fit=crop"
                }
            ]
        };

        // ========================================
        // FUNÇÕES DO CARDÁPIO
        // ========================================
        let categoriaAtual = 'doces';

        function renderizarProdutos(categoria) {
            const productList = document.getElementById('productList');
            const produtosCategoria = produtos[categoria];
            
            productList.innerHTML = '';
            
            produtosCategoria.forEach(produto => {
                const productCard = `
                    <div class="product-card" data-product-id="${produto.id}">
                        <div class="product-image" style="background-image: url('${produto.imagem}')"></div>
                        <div class="product-info">
                            <h3 class="product-title">${produto.nome}</h3>
                            <p class="product-description">${produto.descricao}</p>
                            <div class="product-actions">
                                <span class="product-price">R$ ${produto.preco.toFixed(2).replace('.', ',')}</span>
                                <button class="add-cart-btn" onclick="adicionarAoCarrinho(${produto.id}, '${categoria}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="9" cy="21" r="1"></circle>
                                        <circle cx="20" cy="21" r="1"></circle>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                    </svg>
                                    Adicionar
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                productList.innerHTML += productCard;
            });
        }

        function filtrarCategoria(categoria) {
            categoriaAtual = categoria;
            
            // Atualiza as abas
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelector(`[data-category="${categoria}"]`).classList.add('active');
            
            // Renderiza produtos
            renderizarProdutos(categoria);
        }

        function adicionarAoCarrinho(produtoId, categoria) {
            const produto = produtos[categoria].find(p => p.id === produtoId);
            
            if (!produto) return;

            // Preenche o formulário oculto
            document.getElementById('produtoId').value = produto.id;
            document.getElementById('produtoNome').value = produto.nome;
            document.getElementById('produtoPreco').value = produto.preco;
            document.getElementById('produtoImagem').value = produto.imagem;
            document.getElementById('produtoCategoria').value = categoria;
            document.getElementById('produtoObs').value = ''; // Obs vazia por padrão
            
            // Feedback visual rápido antes de redirecionar
            const button = event.target.closest('.add-cart-btn');
            const originalText = button.innerHTML;
            
            button.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                Adicionando...
            `;
            button.style.background = '#28a745';
            button.disabled = true;
            
            // Submete o formulário após 500ms
            setTimeout(() => {
                document.getElementById('formAdicionarProduto').submit();
            }, 500);
        }

        // Busca de produtos
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const termo = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            
            cards.forEach(card => {
                const titulo = card.querySelector('.product-title').textContent.toLowerCase();
                const descricao = card.querySelector('.product-description').textContent.toLowerCase();
                
                if (titulo.includes(termo) || descricao.includes(termo)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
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

            // Renderiza produtos iniciais
            renderizarProdutos(categoriaAtual);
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

        // Observa cards quando renderizados
        setTimeout(() => {
            document.querySelectorAll('.product-card').forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'all 0.6s ease-out';
                observador.observe(item);
            });
        }, 100);
    </script>

</body>
</html>