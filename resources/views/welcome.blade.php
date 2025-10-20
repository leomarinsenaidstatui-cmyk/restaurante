<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Le Jardin d'Élégance</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cinzel:400,600,700|playfair-display:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <!-- Styles -->
        <style>
            /* Variáveis do tema refinadas */
            :root {
                --gold: #D4AF37;
                --gold-light: #E8C252;
                --gold-dark: #B8941F;
                --dark-red: #8B0000;
                --brown: #5D4037;
                --dark-brown: #2c1e1a;
                --cream: #F5F5DC;
                --light-cream: #F8F3E6;
                --ivory: #FFFFF0;
                --charcoal: #1a1a1a;
            }

            /* Reset e configurações base */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            html {
                scroll-behavior: smooth;
            }

            body {
                font-family: 'Playfair Display', serif;
                font-weight: 400;
                line-height: 1.6;
                color: var(--dark-brown);
                background-color: var(--ivory);
                min-height: 100vh;
                overflow-x: hidden;
            }

            /* Header refinado */
            .restaurant-header {
                background: linear-gradient(135deg, var(--dark-brown) 0%, #000000 100%);
                padding: 2.5rem 0;
                text-align: center;
                color: var(--cream);
                position: relative;
                overflow: hidden;
                box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
            }

            .restaurant-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" opacity="0.05"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="white"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
                z-index: 1;
            }

            .header-content {
                position: relative;
                z-index: 2;
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 2rem;
            }

            .logo-container {
                margin: 0 auto 1.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .header-logo {
                height: 300px; /* Tamanho maior para o logo */
                width: auto;
                filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.4));
            }

            .restaurant-title {
                font-family: 'Cinzel', serif;
                font-size: 3.5rem;
                font-weight: 700;
                color: var(--gold);
                margin-bottom: 0.5rem;
                letter-spacing: 2px;
                text-transform: uppercase;
            }

            .restaurant-subtitle {
                font-size: 1.3rem;
                font-style: italic;
                color: var(--cream);
                opacity: 0.9;
                margin-bottom: 1.5rem;
                letter-spacing: 1px;
            }

            .header-divider {
                width: 200px;
                height: 2px;
                background: linear-gradient(90deg, transparent 0%, var(--gold) 50%, transparent 100%);
                margin: 1.5rem auto;
            }

            /* Main Content refinado */
            .main-content {
                max-width: 1400px;
                margin: 0 auto;
                padding: 5rem 2rem;
            }

            .welcome-section {
                text-align: center;
                margin-bottom: 5rem;
                position: relative;
            }

            .welcome-title {
                font-family: 'Cinzel', serif;
                font-size: 2.5rem;
                color: var(--dark-brown);
                margin-bottom: 1.5rem;
                letter-spacing: 1px;
            }

            .welcome-description {
                font-size: 1.2rem;
                line-height: 1.8;
                color: var(--brown);
                max-width: 900px;
                margin: 0 auto 2.5rem;
                font-weight: 400;
            }

            /* Hero Image */
            .hero-image {
                width: 100%;
                height: 500px;
                background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                            url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
                background-size: cover;
                background-position: center;
                border-radius: 5px;
                margin: 2.5rem 0;
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
                position: relative;
                overflow: hidden;
            }

            .hero-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.3);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                text-align: center;
                padding: 2rem;
            }

            .hero-text {
                max-width: 700px;
            }

            .hero-text h2 {
                font-family: 'Cinzel', serif;
                font-size: 2.2rem;
                margin-bottom: 1.5rem;
                color: var(--gold);
            }

            .hero-text p {
                font-size: 1.1rem;
                line-height: 1.7;
                margin-bottom: 2rem;
            }

            /* Dishes Section */
            .dishes-section {
                margin: 5rem 0;
            }

            .section-title {
                font-family: 'Cinzel', serif;
                font-size: 2.5rem;
                text-align: center;
                color: var(--dark-brown);
                margin-bottom: 3rem;
                position: relative;
            }

            .section-title::after {
                content: '';
                position: absolute;
                bottom: -10px;
                left: 50%;
                transform: translateX(-50%);
                width: 100px;
                height: 2px;
                background: var(--gold);
            }

            .dishes-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }

            .dish-card {
                background: white;
                border-radius: 5px;
                overflow: hidden;
                box-shadow: 0 10px 25px rgba(93, 64, 55, 0.1);
                transition: transform 0.4s ease, box-shadow 0.4s ease;
            }

            .dish-card:hover {
                transform: translateY(-10px);
                box-shadow: 0 15px 35px rgba(93, 64, 55, 0.15);
            }

            .dish-image {
                width: 100%;
                height: 250px;
                object-fit: cover;
            }

            .dish-content {
                padding: 1.5rem;
            }

            .dish-name {
                font-family: 'Cinzel', serif;
                font-size: 1.4rem;
                color: var(--brown);
                margin-bottom: 0.5rem;
            }

            .dish-description {
                color: var(--dark-brown);
                font-size: 0.95rem;
                line-height: 1.6;
                margin-bottom: 1rem;
            }

            .dish-price {
                font-family: 'Cinzel', serif;
                color: var(--gold);
                font-weight: 600;
                font-size: 1.2rem;
            }

            /* Features Grid refinado */
            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 2.5rem;
                margin: 4rem 0;
            }

            .feature-card {
                background: white;
                padding: 2.5rem 2rem;
                border-radius: 5px;
                text-align: center;
                box-shadow: 0 10px 25px rgba(93, 64, 55, 0.08);
                border-top: 4px solid var(--gold);
                transition: transform 0.4s ease, box-shadow 0.4s ease;
                position: relative;
                overflow: hidden;
            }

            .feature-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, var(--gold) 0%, var(--dark-red) 100%);
                transform: scaleX(0);
                transition: transform 0.4s ease;
            }

            .feature-card:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 35px rgba(93, 64, 55, 0.15);
            }

            .feature-card:hover::before {
                transform: scaleX(1);
            }

            .feature-icon {
                font-size: 2.5rem;
                color: var(--gold);
                margin-bottom: 1.5rem;
                text-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
            }

            .feature-title {
                font-family: 'Cinzel', serif;
                font-size: 1.5rem;
                color: var(--brown);
                margin-bottom: 1.2rem;
                letter-spacing: 1px;
            }

            .feature-description {
                color: var(--dark-brown);
                line-height: 1.7;
                font-size: 1.05rem;
            }

            /* Action Buttons refinados */
            .action-buttons {
                display: flex;
                gap: 1.5rem;
                justify-content: center;
                flex-wrap: wrap;
                margin: 3rem 0;
            }

          .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.7rem;
    padding: 16px 40px;
    text-decoration: none;
    border-radius: 50px;
    font-family: 'Cinzel', serif;
    font-weight: 700;
    font-size: 1.05rem;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    border: none;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    text-transform: uppercase;
    animation: fadeIn 1s ease-out;
    box-shadow: 
        0 8px 20px rgba(212, 175, 55, 0.3),
        0 4px 8px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.4),
        inset 0 -2px 0 rgba(0, 0, 0, 0.2);
}

.btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.6s ease;
}

.btn:hover::before {
    left: 100%;
}

.btn:active {
    transform: translateY(1px) scale(0.98);
}

.btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.3s ease, height 0.3s ease;
}

.btn:active::after {
    width: 100%;
    height: 100%;
    transition: width 0.2s ease, height 0.2s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold-dark) 100%);
    color: var(--brown-dark);
    box-shadow: 
        0 8px 20px rgba(212, 175, 55, 0.3),
        0 4px 8px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.4),
        inset 0 -2px 0 rgba(0, 0, 0, 0.2);
    animation: fadeIn 1s ease-out, float 3s ease-in-out infinite;
}

.btn-primary:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 
        0 12px 25px rgba(212, 175, 55, 0.4),
        0 6px 12px rgba(4, 145, 51, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.5),
        inset 0 -2px 0 rgba(0, 0, 0, 0.2);
    background: linear-gradient(135deg, var(--gold-light) 0%, var(--gold) 100%);
}

.btn-primary:active {
    transform: translateY(1px) scale(0.98);
    box-shadow: 
        0 4px 12px rgba(212, 175, 55, 0.3),
        0 2px 4px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.3),
        inset 0 -1px 0 rgba(0, 0, 0, 0.2);
}

.btn-secondary {
    background: transparent;
    color: var(--brown);
    border: 2px solid var(--brown);
    box-shadow: 
        0 5px 15px rgba(93, 64, 55, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

.btn-secondary:hover {
    background: linear-gradient(135deg, var(--brown) 0%, var(--brown-dark) 100%);
    color: white;
    transform: translateY(-3px) scale(1.02);
    box-shadow: 
        0 10px 20px rgba(93, 64, 55, 0.3),
        0 5px 10px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    border-color: transparent;
}

.btn-secondary:active {
    transform: translateY(1px) scale(0.98);
    box-shadow: 
        0 3px 8px rgba(93, 64, 55, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Versões de tamanho */
.btn-small {
    padding: 12px 28px;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
}

.btn-large {
    padding: 20px 50px;
    font-size: 1.2rem;
    letter-spacing: 1.5px;
}

/* Efeito de ícone */
.btn i {
    transition: transform 0.3s ease;
}

.btn:hover i {
    transform: translateX(3px) scale(1.1);
}

            /* Navigation refinada */
            .navigation {
                display: flex;
                gap: 1.2rem;
                justify-content: center;
                flex-wrap: wrap;
                margin: 2.5rem 0;
            }

            .nav-link {
                color: var(--brown);
                text-decoration: none;
                padding: 8px 18px;
                border: 1px solid transparent;
                border-radius: 2px;
                transition: all 0.3s ease;
                font-weight: 500;
                position: relative;
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 50%;
                width: 0;
                height: 1px;
                background: var(--gold);
                transition: all 0.3s ease;
                transform: translateX(-50%);
            }

            .nav-link:hover {
                color: var(--gold);
            }

            .nav-link:hover::after {
                width: 80%;
            }

            /* Awards Section */
            .awards-section {
                background: linear-gradient(135deg, var(--light-cream) 0%, #ffffff 100%);
                padding: 4rem 2rem;
                margin: 4rem 0;
                text-align: center;
                border-top: 1px solid rgba(212, 175, 55, 0.2);
                border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            }

            .awards-title {
                font-family: 'Cinzel', serif;
                font-size: 2.2rem;
                color: var(--brown);
                margin-bottom: 2.5rem;
            }

            .awards-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 1.5rem;
                max-width: 1100px;
                margin: 0 auto;
            }

            .award-item {
                padding: 1.5rem;
            }

            .award-icon {
                font-size: 2.2rem;
                color: var(--gold);
                margin-bottom: 0.8rem;
            }

            .award-name {
                font-family: 'Cinzel', serif;
                font-size: 1.2rem;
                color: var(--dark-brown);
                margin-bottom: 0.5rem;
            }

            .award-year {
                color: var(--brown);
                font-style: italic;
                font-size: 0.9rem;
            }

            /* Footer refinado e mais compacto */
            .restaurant-footer {
                background: var(--charcoal);
                color: var(--cream);
                text-align: center;
                padding: 3rem 2rem 2rem;
                margin-top: 5rem;
                position: relative;
            }

            .restaurant-footer::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 4px;
                background: linear-gradient(90deg, var(--gold) 0%, var(--dark-red) 100%);
            }

            .footer-content {
                max-width: 1000px;
                margin: 0 auto;
            }

            .footer-logo {
                margin: 0 auto 1rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .footer-logo-img {
                height: 220px; /* Logo maior no footer também */
                width: auto;
                filter: brightness(0) invert(1);
                margin-top: 50px;
            }

            .footer-title {
                font-family: 'Cinzel', serif;
                font-size: 1.6rem;
                margin-bottom: 1.5rem;
                color: var(--gold);
                letter-spacing: 1px;
            }

            .contact-info {
                margin: 1.5rem 0;
                line-height: 1.8;
                font-size: 1rem;
            }

            .contact-info i {
                width: 20px;
                color: var(--gold);
            }

            .social-links {
                display: flex;
                justify-content: center;
                gap: 1.2rem;
                margin: 1.5rem 0;
            }

            .social-link {
                color: var(--cream);
                font-size: 1.3rem;
                transition: color 0.3s ease;
            }

            .social-link:hover {
                color: var(--gold);
            }

            .copyright {
                margin-top: 2rem;
                padding-top: 1.5rem;
                border-top: 1px solid rgba(212, 175, 55, 0.2);
                color: var(--cream);
                opacity: 0.7;
                font-size: 0.85rem;
                letter-spacing: 0.5px;
            }

            /* Responsive refinado */
            @media (max-width: 1024px) {
                .restaurant-title {
                    font-size: 3rem;
                }
                
                .welcome-title {
                    font-size: 2.2rem;
                }
                
                .hero-image {
                    height: 450px;
                }
            }

            @media (max-width: 768px) {
                .restaurant-title {
                    font-size: 2.5rem;
                }

                .restaurant-subtitle {
                    font-size: 1.2rem;
                }

                .welcome-title {
                    font-size: 2rem;
                }

                .welcome-description {
                    font-size: 1.1rem;
                }

                .main-content {
                    padding: 3.5rem 1.5rem;
                }

                .action-buttons {
                    flex-direction: column;
                    align-items: center;
                }

                .btn {
                    width: 100%;
                    max-width: 280px;
                    justify-content: center;
                }

                .features-grid {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .feature-card {
                    padding: 2rem 1.5rem;
                }
                
                .hero-image {
                    height: 350px;
                }
                
                .hero-text h2 {
                    font-size: 1.8rem;
                }

                .dishes-grid {
                    grid-template-columns: 1fr;
                }

                .header-logo {
                    height: 140px; /* Logo menor em tablets */
                }

                .footer-logo-img {
                    height: 100px; /* Logo menor em tablets */
                }
            }

            @media (max-width: 480px) {
                .restaurant-header {
                    padding: 2rem 0;
                }

                .restaurant-title {
                    font-size: 2rem;
                }

                .welcome-title {
                    font-size: 1.8rem;
                }
                
                .hero-image {
                    height: 300px;
                }
                
                .awards-title {
                    font-size: 1.8rem;
                }

                .section-title {
                    font-size: 2rem;
                }

                .header-logo {
                    height: 120px; /* Logo menor em mobile */
                }

                .footer-logo-img {
                    height: 80px; /* Logo menor em mobile */
                }
            }
        </style>
    </head>
    <body>
        <!-- Header -->
        <header class="restaurant-header">
            <div class="header-content">
                <div class="logo-container">
                    <img src="logo.png" alt="Le Jardin d'Élégance" class="header-logo">
                </div>
                <h1 class="restaurant-title">Le Jardin d'Élégance</h1>
                <p class="restaurant-subtitle">O Epítome da Excelência Gastronômica desde 1995</p>
                <div class="header-divider"></div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <section class="welcome-section">
                <h2 class="welcome-title">Bem-vindo ao Nosso Refinado Universo Gastronômico</h2>
                <p class="welcome-description">
                    No Le Jardin d'Élégance, transcendemos os limites da culinária para criar uma experiência sensorial incomparável. 
                    Nossa equipe de chefs, premiados internacionalmente, combina técnicas ancestrais da haute cuisine francesa com 
                    uma abordagem contemporânea, utilizando apenas os ingredientes mais exclusivos e raros do mundo.
                </p>
                
                <div class="hero-image">
                    <div class="hero-overlay">
                        <div class="hero-text">
                            <h2>Uma Jornada Sensorial Única</h2>
                            <p>Descubra sabores que contam histórias, em um ambiente que é uma ode à elegância e sofisticação. Cada visita ao Le Jardin d'Élégance é uma celebração dos sentidos.</p>
                            <a href="{{ route('tabelanoticias') }}" class="btn btn-primary">
                                <i class="fas fa-calendar-alt"></i> Reservar uma Experiência
                            </a>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="{{ route('cardapio') }}" class="btn btn-primary">
                        <i class="fas fa-book-open"></i> Explorar Nossas Criações
                    </a>
                    <a href="{{ route('tabelanoticias') }}" class="btn btn-secondary">
                        <i class="fas fa-concierge-bell"></i> Garantir Seu Lugar
                    </a>
                </div>
            </section>

            <!-- Dishes Section -->
            <section class="dishes-section">
                <h2 class="section-title">Nossas Especialidades</h2>
                <div class="dishes-grid">
                    <div class="dish-card">
                        <img src="https://img.band.uol.com.br/image/2024/11/01/pithivier-de-pato-com-foie-gras-mousseline-e-trufas-ao-molho-de-vinho-e-amoras-153216.jpg" alt="Foie Gras com Geleia de Trufas" class="dish-image">
                        <div class="dish-content">
                            <h3 class="dish-name">Foie Gras com Geleia de Trufas</h3>
                            <p class="dish-description">Foie gras artesanal acompanhado de geleia de trufas negras e pão brioche fresco.</p>
                            <p class="dish-price">R$ 185</p>
                        </div>
                    </div>
                    <div class="dish-card">
                        <img src="https://panelabruta.com.br/wp-content/uploads/2025/04/Lagosta-ao-Thermidor-Classica.jpg" alt="Lagosta Thermidor" class="dish-image">
                        <div class="dish-content">
                            <h3 class="dish-name">Lagosta Thermidor</h3>
                            <p class="dish-description">Lagosta australiana gratinada com molho thermidor e queijos especiais.</p>
                            <p class="dish-price">R$ 320</p>
                        </div>
                    </div>
                    <div class="dish-card">
                        <img src="https://i.panelinha.com.br/i1/bk-7458-sufle-de-choco-ritacp9ep01-ay-8083.webp" alt="Soufflé au Chocolat" class="dish-image">
                        <div class="dish-content">
                            <h3 class="dish-name">Soufflé au Chocolat</h3>
                            <p class="dish-description">Soufflé de chocolate belga acompanhado de sorvete de baunilha do Madagascar.</p>
                            <p class="dish-price">R$ 95</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features -->
            <section class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3 class="feature-title">Alta Gastronomia</h3>
                    <p class="feature-description">
                        Nossa cozinha é liderada pelo Chef Émile Laurent, premiado com três estrelas Michelin. 
                        Cada prato é uma obra-prima que combina técnica impecável com ingredientes da mais alta qualidade, 
                        muitos deles exclusivos de pequenos produtores franceses.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-wine-glass-alt"></i>
                    </div>
                    <h3 class="feature-title">Acervo Vinícola Exclusivo</h3>
                    <p class="feature-description">
                        Nossa adega abriga mais de 5.000 garrafas selecionadas, incluindo vinhos raros e edições limitadas. 
                        Nosso sommelier, Antoine Dubois, criou harmonizações perfeitas para elevar cada experiência gastronômica.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 class="feature-title">Ambiente Exclusivo</h3>
                    <p class="feature-description">
                        Projetado pelo renomado arquiteto Jean-Luc Moreau, nosso salão principal oferece uma atmosfera de 
                        sofisticação absoluta. Detalhes em ouro, cristais Swarovski e obras de arte originais criam um cenário 
                        digno das ocasiões mais especiais.
                    </p>
                </div>
            </section>

            <!-- Awards Section -->
            <section class="awards-section">
                <h2 class="awards-title">Reconhecimento Internacional</h2>
                <div class="awards-grid">
                    <div class="award-item">
                        <div class="award-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="award-name">3 Estrelas Michelin</h3>
                        <p class="award-year">Concedido em 2023</p>
                    </div>
                    <div class="award-item">
                        <div class="award-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h3 class="award-name">The World's 50 Best</h3>
                        <p class="award-year">Posição #24 em 2023</p>
                    </div>
                    <div class="award-item">
                        <div class="award-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3 class="award-name">Five Diamond Award</h3>
                        <p class="award-year">Concedido desde 2018</p>
                    </div>
                    <div class="award-item">
                        <div class="award-icon">
                            <i class="fas fa-medal"></i>
                        </div>
                        <h3 class="award-name">Grand Prix de la Cuisine</h3>
                        <p class="award-year">Vencedor 2022</p>
                    </div>
                </div>
            </section>

            <!-- Navigation -->
            
                <div class="navigation">
                   
                        <a href="{{ route('login') }}" class="nav-link">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>

                    
                            <a href="{{ route('register') }}" class="nav-link">
                                <i class="fas fa-user-plus"></i> Cadastrar-se
                            </a>
                      
                </div>
          
        </main>

        <!-- Footer -->
        <footer class="restaurant-footer">
            <div class="footer-content">
                <div class="footer-logo">
                    <img src="logo.png" alt="Le Jardin d'Élégance" class="footer-logo-img">
                </div>
                
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt"></i> Avenida Paulista, 2073 - Jardins - São Paulo/SP</p>
                    <p><i class="fas fa-phone"></i> (11) 3088-9999</p>
                    <p><i class="fas fa-envelope"></i> concierge@lejardindeligance.com.br</p>
                </div>

                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-tripadvisor"></i></a>
                </div>

                <div class="copyright">
                    <p>Le Jardin d'Élégance &copy; 2023 - Reservado o direito de admissão. Experiência exclusiva para clientes selecionados.</p>
                </div>
            </div>
        </footer>
    </body>
</html>