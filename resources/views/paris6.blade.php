<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Jardin d'Élégance | Restaurante de Luxo</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --vermelho: #1a472a;
            --dourado: #D4AF37;
            --marrom: #1a472a;
            --alaranjado: #8B0000;
            --bege: #F5F5DC;
        }
        
        body {
            font-family: 'Playfair Display', serif;
            color: #333;
            background-color: var(--bege);
            scroll-behavior: smooth;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cinzel', serif;
            font-weight: 600;
        }
        
        .navbar {
            background-color: #1a472a;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            transition: background-color 0.3s;
        }
        
        .navbar.scrolled {
            background-color: rgba(0, 50, 4, 0.536);
        }
        
        .navbar-brand {
            font-family: 'Cinzel', serif;
            font-size: 1.8rem;
            color: var(--dourado) !important;
            font-weight: 700;
        }
        
        .nav-link {
            color: var(--bege) !important;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--dourado) !important;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--dourado);
            transition: width 0.3s;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .hero-section {
            background: linear-gradient(rgba(93, 64, 55, 0.7), rgba(93, 64, 55, 0.7)), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInDown 1.5s;
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            font-style: italic;
            animation: fadeInUp 1.5s;
        }
        
      .btn-gold {
    background: linear-gradient(135deg, var(--dourado) 0%, var(--dourado-escuro) 100%);
    color: var(--marrom-escuro);
    font-weight: 700;
    font-size: 16px;
    padding: 16px 40px;
    border: none;
    border-radius: 50px;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
    box-shadow: 
        0 8px 20px rgba(212, 175, 55, 0.3),
        0 4px 8px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.4),
        inset 0 -2px 0 rgba(0, 0, 0, 0.2);
    text-transform: uppercase;
    letter-spacing: 1px;
    cursor: pointer;
    animation: fadeIn 1s ease-out, float 3s ease-in-out infinite;
}

.btn-gold::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(255, 255, 255, 0.4), 
        transparent);
    transition: left 0.6s ease;
}

.btn-gold:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 
        0 12px 25px rgba(212, 175, 55, 0.4),
        0 6px 12px rgba(0, 0, 0, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.5),
        inset 0 -2px 0 rgba(0, 0, 0, 0.2);
    background: linear-gradient(135deg, var(--dourado-claro) 0%, var(--dourado) 100%);
}

.btn-gold:hover::before {
    left: 100%;
}

.btn-gold:active {
    transform: translateY(1px) scale(0.98);
    box-shadow: 
        0 4px 12px rgba(212, 175, 55, 0.3),
        0 2px 4px rgba(0, 0, 0, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.3),
        inset 0 -1px 0 rgba(0, 0, 0, 0.2);
}

.btn-gold::after {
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

.btn-gold:active::after {
    width: 100%;
    height: 100%;
    transition: width 0.2s ease, height 0.2s ease;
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

/* Versão com ícone */
.btn-gold.with-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 16px 35px;
}

.btn-gold.with-icon i {
    font-size: 18px;
    transition: transform 0.3s ease;
}

.btn-gold.with-icon:hover i {
    transform: translateX(3px) scale(1.1);
}

/* Versão outline */
.btn-gold.outline {
    background: transparent;
    color: var(--dourado);
    border: 2px solid var(--dourado);
    box-shadow: none;
}

.btn-gold.outline:hover {
    background: var(--dourado);
    color: var(--marrom-escuro);
    box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
}

/* Versão pequena */
.btn-gold.small {
    padding: 12px 28px;
    font-size: 14px;
    letter-spacing: 0.5px;
}

/* Versão grande */
.btn-gold.large {
    padding: 20px 50px;
    font-size: 18px;
    letter-spacing: 1.5px;
}
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: var(--dourado);
        }
        
        .about-section {
            padding: 100px 0;
            background-color: white;
        }
        
        .menu-section {
            padding: 100px 0;
            background-color: var(--bege);
        }
        
        .menu-card {
            background-color: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            margin-bottom: 30px;
            height: 100%;
        }
        
        .menu-card:hover {
            transform: translateY(-10px);
        }
        
        .menu-card-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }
        
        .menu-card-body {
            padding: 20px;
        }
        
        .menu-card-title {
            color: var(--marrom);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .menu-card-price {
            color: var(--dourado);
            font-weight: 700;
            font-size: 1.2rem;
        }
        
        .reservation-section {
            padding: 100px 0;
            background: linear-gradient(rgba(0, 49, 19, 0.8), rgba(0, 60, 7, 0.707)), url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
        }
        
        .form-control {
            border-radius: 0;
            border: none;
            padding: 12px 15px;
            margin-bottom: 20px;
            background-color: rgba(255, 255, 255, 0.9);
        }
        
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        
        .gallery-section {
            padding: 100px 0;
            background-color: white;
        }
        
        .gallery-item {
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
            cursor: pointer;
        }
        
        .gallery-item img {
            width: 100%;
            transition: transform 0.5s;
        }
        
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 139, 49, 0.438);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        
        footer {
            background-color: var(--marrom);
            color: var(--bege);
            padding: 60px 0 30px;
        }
        
        .footer-title {
            color: var(--dourado);
            margin-bottom: 20px;
            font-size: 1.3rem;
        }
        
        .social-icons a {
            color: var(--bege);
            font-size: 1.5rem;
            margin-right: 15px;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--dourado);
        }
        
        .copyright {
            border-top: 1px solid rgba(245, 245, 220, 0.3);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            font-size: 0.9rem;
        }
        
        /* Animações */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsividade */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .hero-section {
                height: 80vh;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
           <img src="logo.png" alt="" style="height: 115px">
            <a class="navbar-brand" href="#" style="font-size: 20px">Le Jardin d'Élégance</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Sobre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Galeria</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#reservation">Reservas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contato</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="hero-title">Le Jardin d'Élégance</h1>
                    <p class="hero-subtitle">Uma experiência gastronômica única em um ambiente sofisticado</p>
                    <a href="#reservation" class="btn btn-gold">Faça sua reserva</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">Sobre Nós</h2>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-6" style="font-size: 17px">
                    <p>Fundado em 1995, o Le Jardin d'Élégance tornou-se referência em gastronomia sofisticada, combinando tradição culinária francesa com toques contemporâneos.</p>
                    <p>Nossos chefs, formados nas melhores escolas de culinária da Europa, selecionam ingredientes frescos e de alta qualidade para criar pratos que são verdadeiras obras de arte.</p>
                    <p>Localizado em um edifício histórico no coração da cidade, nosso restaurante oferece uma atmosfera íntima e elegante, perfeita para ocasiões especiais.</p>
                </div>
                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1554679665-f5537f187268?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" class="img-fluid rounded" alt="Interior do restaurante">
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="menu-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">Destaques do Menu</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="menu-card">
                        <div class="menu-card-img" style="background-image: url ('flux-dev-cludio-9a21014ea8-r1oil4ly2slie9470zpi7cs9.jpg;"></div>
                        <div class="menu-card-body">
                            <h4 class="menu-card-title">Foie Gras com Geleia de Figo</h4>
                            <p>Foie gras artesanal servido com geleia de figo caseira e torradas de brioche.</p>
                            <div class="menu-card-price">R$ 89,00</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-card">
                        <div class="menu-card-img" style="background-image: url('https://www.becel.com.br/-/media/Project/Upfield/Brands/Becel-NL/Becel-BR/Assets/Recipes/1ece2fc2-06f1-4192-9f44-3b733aefbf03.jpg?rev=d0d5a6564b8742428619b39acd765293');"></div>
                        <div class="menu-card-body">
                            <h4 class="menu-card-title">Filé Mignon ao Molho de Vinho Tinto</h4>
                            <p>Corte premium de filé mignon com molho redução de vinho tinto e legumes sautée.</p>
                            <div class="menu-card-price">R$ 145,00</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-card">
                        <div class="menu-card-img" style="background-image: url('https://i.panelinha.com.br/i1/bk-7458-sufle-de-choco-ritacp9ep01-ay-8083.webp');"></div>
                        <div class="menu-card-body">
                            <h4 class="menu-card-title">Soufflé de Chocolate Belga</h4>
                            <p>Sobremesa clássica francesa com chocolate belga de alta qualidade e sorvete de baunilha.</p>
                            <div class="menu-card-price">R$ 42,00</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <a href="{{route("cardapio")}}" class="btn btn-gold">Ver Menu Completo</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="gallery-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title">Nossa Galeria</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Ambiente do restaurante">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus fa-3x"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1554679665-f5537f187268?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Interior do restaurante">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus fa-3x"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="gallery-item">
                        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Prato do chef">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus fa-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reservation Section -->
    <section id="reservation" class="reservation-section">
        <div class="container">
            <form action="{{route('salva_formulario')}}" method="POST">
                            @csrf
            <div class="row">
                <div class="col-12">
                    <h2 class="section-title text-white">Faça sua Reserva</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form id="reservationForm">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Nome completo" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control" id="email" placeholder="E-mail" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="phone" class="form-control" id="phone" placeholder="Telefone" required>
                            </div>
                            <div class="col-md-6">
                                <input type="number" name="guests" class="form-control" id="guests" placeholder="Número de pessoas" min="1" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="date" name="date" class="form-control" id="date" required>
                            </div>
                            <div class="col-md-6">
                                <input type="time" name="time" class="form-control" id="time" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <textarea name="note" class="form-control" id="note" placeholder="Observações especiais" rows="4"></textarea>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-gold">Reservar Mesa</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4 class="footer-title">Le Jardin d'Élégance</h4>
                    <p>Rua das Flores, 123<br>Centro, São Paulo - SP<br>CEP: 01234-567</p>
                    <p>Telefone: (11) 3456-7890<br>E-mail: contato@lejardindeligance.com.br</p>
                </div>
                <div class="col-md-4">
                    <h4 class="footer-title">Horário de Funcionamento</h4>
                    <p>Segunda a Quinta: 18h - 23h<br>Sexta e Sábado: 18h - 00h<br>Domingo: 18h - 22h</p>
                </div>
                <div class="col-md-4">
                    <h4 class="footer-title">Siga-nos</h4>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="copyright">
                        <p>&copy; 2023 Le Jardin d'Élégance. Todos os direitos reservados.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Form submission with SweetAlert
        document.getElementById('reservationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;
            const guests = document.getElementById('guests').value;
            
            // Format date
            const formattedDate = new Date(date).toLocaleDateString('pt-BR');
            
            // SweetAlert confirmation
            Swal.fire({
                title: 'Reserva Confirmada!',
                html: `
                    <div style="text-align: left;">
                        <p><strong>Nome:</strong> ${name}</p>
                        <p><strong>Data:</strong> ${formattedDate}</p>
                        <p><strong>Horário:</strong> ${time}</p>
                        <p><strong>Número de pessoas:</strong> ${guests}</p>
                    </div>
                    <p style="margin-top: 20px;">Sua reserva foi realizada com sucesso! Enviamos um e-mail de confirmação.</p>
                `,
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#D4AF37',
                background: '#F5F5DC',
                customClass: {
                    title: 'swal-title-custom',
                    confirmButton: 'swal-button-custom'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Reset form
                    document.getElementById('reservationForm').reset();
                }
            });
        });

        // Set minimum date to today for reservation
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const dd = String(today.getDate()).padStart(2, '0');
            const mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
            const yyyy = today.getFullYear();
            
            const minDate = yyyy + '-' + mm + '-' + dd;
            document.getElementById('date').setAttribute('min', minDate);
        });
    </script>
</body>
</html>