<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio Interativo - Le Jardin d'Élégance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --vermelho: #1a472a;;
            --dourado: #D4AF37;
            --marrom: #1a472a;
            --alaranjado: #FF8C00;
            --bege: #F5F5DC;
            --papel: #F8F3E6;
        }
        
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(135deg, #2c1e1a 0%, var(--marrom) 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        .book-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .book {
            width: 900px;
            height: 600px;
            position: relative;
            perspective: 2000px;
        }
        
        .page {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            transform-style: preserve-3d;
            transition: transform 1.2s cubic-bezier(0.645, 0.045, 0.355, 1);
            transform-origin: left center;
            cursor: pointer;
        }
        
        .front, .back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            border: 1px solid #d4af3780;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            background-color: var(--papel);
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%239C92AC' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .front {
            z-index: 2;
            transform: rotateY(0deg);
        }
        
        .back {
            transform: rotateY(180deg);
        }
        
        .page.flipped {
            transform: rotateY(-180deg);
        }
        
        .page-content {
            padding: 40px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .page-title {
            color: var(--marrom);
            border-bottom: 2px solid var(--dourado);
            padding-bottom: 15px;
            margin-bottom: 25px;
            text-align: center;
            font-family: 'Cinzel', serif;
        }
        
        .menu-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            color: var(--vermelho);
            font-size: 1.3rem;
            margin-bottom: 15px;
            border-left: 4px solid var(--dourado);
            padding-left: 10px;
            font-family: 'Cinzel', serif;
        }
        
        .menu-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #d4af3740;
        }
        
        .item-name {
            flex: 1;
            font-weight: 500;
        }
        
        .item-price {
            color: var(--dourado);
            font-weight: 600;
            margin-left: 15px;
        }
        
        .item-description {
            font-size: 0.9rem;
            color: #666;
            font-style: italic;
            margin-top: 3px;
            width: 100%;
        }
        
        .page-number {
            position: absolute;
            bottom: 15px;
            right: 20px;
            color: var(--dourado);
            font-size: 0.9rem;
        }
        
        .cover {
            background: linear-gradient(135deg, var(--marrom) 0%, var(--vermelho) 100%);
            color: var(--dourado);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        
        .cover-title {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            font-family: 'Cinzel', serif;
        }
        
        .cover-subtitle {
            font-size: 1.5rem;
            font-style: italic;
            margin-bottom: 30px;
        }
        
        .restaurant-logo {
            font-size: 5rem;
            margin-bottom: 30px;
            color: var(--dourado);
        }
        
        .back-cover {
            background: linear-gradient(135deg, var(--marrom) 0%, var(--vermelho) 100%);
            color: var(--dourado);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        
        .navigation-controls {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 20px;
            z-index: 100;
        }
        
        .btn-nav {
            background-color: var(--dourado);
            color: var(--marrom);
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            cursor: pointer;
        }
        
        .btn-nav:hover {
            background-color: var(--alaranjado);
            transform: scale(1.1);
        }
        
        .btn-nav:disabled {
            background-color: #cccccc;
            color: #666666;
            cursor: not-allowed;
            transform: none;
        }

        
        .page-indicator {
            position: fixed;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--dourado);
            font-size: 1.2rem;
            background-color: rgba(93, 64, 55, 0.8);
            padding: 10px 20px;
            border-radius: 20px;
            z-index: 100;
            font-family: 'Cinzel', serif;
        }
        
        /* Efeito de curvatura da página durante o flip */
        .page::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to left, rgba(0,0,0,0.1) 0%, transparent 5%);
            z-index: 3;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .page.flipped::before {
            opacity: 1;
        }
        
        @media (max-width: 992px) {
            .book {
                width: 95vw;
                height: 70vh;
            }
            
            .page-content {
                padding: 20px;
            }
            
            .cover-title {
                font-size: 2rem;
            }
            
            .restaurant-logo {
                font-size: 3rem;
            }
        }
        
        @media (max-width: 768px) {
            .book {
                height: 60vh;
            }
            
            .navigation-controls {
                bottom: 20px;
            }
            
            .btn-nav {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="page-indicator">Página <span id="current-page">1</span> de <span id="total-pages">6</span></div>
    
    <div class="book-container">
        <div class="book" id="book">
            <!-- Página 1 (Capa) -->
            <div class="page" id="page1">
                <div class="front cover">
                    <div class="page-content">
                        <div class="restaurant-logo">
                            <img src="logo.png" alt="">
                        </div>
                        
                       
                    </div>
                </div>
                <div class="back">
                    <div class="page-content">
                        <h2 class="page-title">Entradas</h2>
                        
                        <div class="menu-section">
                            <h3 class="section-title">Frias</h3>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Terrine de Foie Gras</div>
                                    <div class="item-description">Com geleia de figo e torradas de brioche</div>
                                </div>
                                <div class="item-price">R$ 89,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Salmão Gravadlax</div>
                                    <div class="item-description">Com endro, mostarda e pão de centeio</div>
                                </div>
                                <div class="item-price">R$ 78,00</div>
                            </div>

                             <!-- Que site mais belezinha! -->
                        </div>
                        
                        <div class="menu-section">
                            <h3 class="section-title">Quentes</h3>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Bolinho de Lagosta</div>
                                    <div class="item-description">Com maionese de açafrão e limão siciliano</div>
                                </div>
                                <div class="item-price">R$ 95,00</div>
                            </div>
                        </div>
                        
                        <div class="page-number">2</div>
                    </div>
                </div>
            </div>
            
            <!-- Página 2 -->
            <div class="page" id="page2">
                <div class="front">
                    <div class="page-content">
                        <h2 class="page-title">Pratos Principais</h2>
                        
                        <div class="menu-section">
                            <h3 class="section-title">Carnes</h3>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Filé Mignon Wellington</div>
                                    <div class="item-description">Com foie gras, cogumelos e massa folhada</div>
                                </div>
                                <div class="item-price">R$ 165,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Costela de Cordeiro</div>
                                    <div class="item-description">Com purê de batata trufado e legumes assados</div>
                                </div>
                                <div class="item-price">R$ 158,00</div>
                            </div>
                        </div>
                        
                        <div class="page-number">3</div>
                    </div>
                </div>
                <div class="back">
                    <div class="page-content">
                        <h2 class="page-title">Pratos Principais</h2>
                        
                        <div class="menu-section">
                            <h3 class="section-title">Frutos do Mar</h3>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Lagosta Thermidor</div>
                                    <div class="item-description">Gratinada com queijo gruyère e mostarda dijon</div>
                                </div>
                                <div class="item-price">R$ 198,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Risotto de Camarão</div>
                                    <div class="item-description">Com açafrão e parmesão reggiano</div>
                                </div>
                                <div class="item-price">R$ 125,00</div>
                            </div>
                        </div>
                        
                        <div class="page-number">4</div>
                    </div>
                </div>
            </div>
            
            <!-- Página 3 -->
            <div class="page" id="page3">
                <div class="front">
                    <div class="page-content">
                        <h2 class="page-title">Sobremesas</h2>
                        
                        <div class="menu-section">
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Soufflé de Chocolate</div>
                                    <div class="item-description">Com sorvete de baunilha madagascar</div>
                                </div>
                                <div class="item-price">R$ 42,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Crème Brûlée</div>
                                    <div class="item-description">Com baunilha tahiti e frutas vermelhas</div>
                                </div>
                                <div class="item-price">R$ 38,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Tarte Tatin</div>
                                    <div class="item-description">Torta de maçã caramelizada com creme anglaise</div>
                                </div>
                                <div class="item-price">R$ 45,00</div>
                            </div>
                        </div>
                        
                        <div class="page-number">5</div>
                    </div>
                </div>
                <div class="back">
                    <div class="page-content">
                        <h2 class="page-title">Vinhos</h2>
                        
                        <div class="menu-section">
                            <h3 class="section-title">Por Taça</h3>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Chardonnay, Burgundy</div>
                                    <div class="item-description">2019 - Notas de baunilha e frutas tropicais</div>
                                </div>
                                <div class="item-price">R$ 68,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Cabernet Sauvignon, Napa Valley</div>
                                    <div class="item-description">2018 - Taninos suaves e final prolongado</div>
                                </div>
                                <div class="item-price">R$ 85,00</div>
                            </div>
                        </div>
                        
                        <div class="page-number">6</div>
                    </div>
                </div>
            </div>
            
            <!-- Página 4 (Contracapa) -->
            <div class="page" id="page4">
                <div class="front">
                    <div class="page-content">
                        <h2 class="page-title">Bebidas Especiais</h2>
                        
                        <div class="menu-section">
                            <h3 class="section-title">Coquetéis</h3>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">French 75</div>
                                    <div class="item-description">Gin, champagne, limão e açúcar</div>
                                </div>
                                <div class="item-price">R$ 52,00</div>
                            </div>
                            <div class="menu-item">
                                <div>
                                    <div class="item-name">Kir Royal</div>
                                    <div class="item-description">Champagne e licor de cassis</div>
                                </div>
                                <div class="item-price">R$ 48,00</div>
                            </div>
                        </div>
                        
                        <div class="page-number">7</div>
                    </div>
                </div>
                <div class="back cover back-cover">
                    <div class="page-content">
                        <h2>Obrigado pela visita</h2>
                        <p>Esperamos que tenha apreciado nossa seleção gastronômica.</p>
                        <p>Volte sempre ao Le Jardin d'Élégance!</p>
                        <div class="restaurant-logo">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <p>Horário de funcionamento:<br>
                        Segunda a Sábado: 18h - 23h</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="navigation-controls">
        <button id="prev-page" class="btn-nav" disabled>
            <i class="fas fa-chevron-left"></i>
        </button>
        <button id="next-page" class="btn-nav">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pages = document.querySelectorAll('.page');
            const prevButton = document.getElementById('prev-page');
            const nextButton = document.getElementById('next-page');
            const currentPageSpan = document.getElementById('current-page');
            const totalPagesSpan = document.getElementById('total-pages');
            
            let currentPageIndex = 0;
            const totalPages = pages.length;
            let isAnimating = false;
            
            // Configurar páginas iniciais
            function initializePages() {
                totalPagesSpan.textContent = totalPages * 2; // Porque cada página física tem 2 lados
                
                // Posicionar páginas
                pages.forEach((page, index) => {
                    if (index === 0) {
                        // Primeira página visível
                        page.style.zIndex = totalPages;
                        page.style.left = '0';
                    } else {
                        // Páginas subsequentes empilhadas à direita
                        page.style.zIndex = totalPages - index;
                        page.style.left = '0';
                    }
                });
                
                updateNavigation();
            }
            
            // Virar para a próxima página
            function nextPage() {
                if (isAnimating || currentPageIndex >= totalPages - 1) return;
                
                isAnimating = true;
                const currentPage = pages[currentPageIndex];
                
                // Animar a página atual
                currentPage.classList.add('flipped');
                
                // Atualizar z-index para a próxima página ficar por cima
                setTimeout(() => {
                    pages[currentPageIndex + 1].style.zIndex = totalPages + 1;
                    currentPageIndex++;
                    updateNavigation();
                    isAnimating = false;
                }, 600);
            }
            
            // Virar para a página anterior
            function prevPage() {
                if (isAnimating || currentPageIndex <= 0) return;
                
                isAnimating = true;
                const currentPage = pages[currentPageIndex];
                
                // Reverter animação da página atual
                currentPage.classList.remove('flipped');
                
                // Ajustar z-index
                setTimeout(() => {
                    pages[currentPageIndex].style.zIndex = totalPages - currentPageIndex;
                    currentPageIndex--;
                    updateNavigation();
                    isAnimating = false;
                }, 600);
            }
            
            // Atualizar controles de navegação
            function updateNavigation() {
                currentPageSpan.textContent = (currentPageIndex * 2) + 1;
                
                prevButton.disabled = currentPageIndex === 0;
                nextButton.disabled = currentPageIndex === totalPages - 1;
            }
            
            // Event listeners
            prevButton.addEventListener('click', prevPage);
            nextButton.addEventListener('click', nextPage);
            
            // Navegação por teclado
            document.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowLeft') {
                    prevPage();
                } else if (e.key === 'ArrowRight') {
                    nextPage();
                }
            });
            
            // Navegação por clique na página (para virar)
            pages.forEach((page, index) => {
                if (index > 0) { // Não permitir virar a capa clicando nela
                    page.addEventListener('click', function(e) {
                        // Verificar se o clique foi na metade direita da página
                        const rect = page.getBoundingClientRect();
                        const clickX = e.clientX - rect.left;
                        
                        if (clickX > rect.width / 2 && !page.classList.contains('flipped')) {
                            nextPage();
                        } else if (clickX < rect.width / 2 && page.classList.contains('flipped')) {
                            prevPage();
                        }
                    });
                }
            });
            
            // Inicializar
            initializePages();
        });
    </script>
</body>
</html>