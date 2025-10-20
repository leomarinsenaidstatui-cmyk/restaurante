<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Le Jardin d'Élégance</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a472a;
            --secondary: #d4af37;
            --accent: #8b4513;
            --light: #f5f5dc;
            --lighter: #fefbf6;
            --dark: #0d2818;
            --success: #2e8b57;
            --warning: #daa520;
            --danger: #b22222;
            --gray: #696969;
            --gray-light: #e8e8e8;
            --text: #2c2c2c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--text);
            line-height: 1.6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            background: white;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.05);
        }

        /* Sidebar - Estilo Francês Elegante */
        .sidebar {
            width: 280px;
            background: linear-gradient(165deg, var(--primary) 0%, var(--dark) 100%);
            color: white;
            transition: all 0.4s ease;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none" stroke="%23d4af37" stroke-width="0.5" opacity="0.1"/></svg>');
            z-index: 0;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            position: relative;
            z-index: 1;
        }

        .sidebar-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            letter-spacing: 1px;
        }

        .sidebar-header h2 i {
            margin-right: 12px;
            color: var(--secondary);
            font-size: 28px;
        }

        .sidebar-header p {
            font-size: 13px;
            opacity: 0.8;
            font-style: italic;
        }

        .sidebar-menu {
            padding: 25px 0;
            position: relative;
            z-index: 1;
        }

        .menu-item {
            padding: 14px 25px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            margin: 5px 15px;
            border-radius: 0 8px 8px 0;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(212, 175, 55, 0.15);
            color: white;
            border-left: 4px solid var(--secondary);
            transform: translateX(5px);
        }

        .menu-item i {
            margin-right: 12px;
            width: 22px;
            text-align: center;
            font-size: 18px;
        }

        .menu-item span {
            font-size: 15px;
            font-weight: 500;
        }

        .menu-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(212, 175, 55, 0.4), transparent);
            margin: 20px 25px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fefefe;
        }

        /* Top Bar - Estilo Sofisticado */
        .top-bar {
            background: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.04);
            position: relative;
            z-index: 100;
            border-bottom: 1px solid var(--gray-light);
        }

        .search-bar {
            position: relative;
            width: 320px;
        }

        .search-bar input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border: 1px solid var(--gray-light);
            border-radius: 30px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f9f9f9;
        }

        .search-bar input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.15);
            background: white;
        }

        .search-bar i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .user-menu {
            display: flex;
            align-items: center;
            position: relative;
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-right: 15px;
            cursor: pointer;
            padding: 8px 15px;
            border-radius: 30px;
            transition: all 0.3s;
        }

        .user-info:hover {
            background: #f5f5f5;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--accent) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 12px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }

        .user-details h4 {
            font-size: 15px;
            font-weight: 600;
        }

        .user-details p {
            font-size: 12px;
            color: var(--gray);
        }

        .notification-icon {
            position: relative;
            margin-right: 25px;
            color: var(--gray);
            cursor: pointer;
            padding: 10px;
            border-radius: 50%;
            transition: all 0.3s;
        }

        .notification-icon:hover {
            background: #f5f5f5;
            color: var(--primary);
        }

        .notification-icon i {
            font-size: 20px;
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 220px;
            padding: 12px 0;
            margin-top: 15px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
            border: 1px solid var(--gray-light);
        }

        .dropdown-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s;
        }

        .dropdown-item:hover {
            background: rgba(212, 175, 55, 0.08);
            color: var(--primary);
        }

        .dropdown-item i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            color: var(--secondary);
        }

        .dropdown-divider {
            height: 1px;
            background: var(--gray-light);
            margin: 8px 0;
        }

        /* Content Area */
        .content-area {
            padding: 30px;
            flex: 1;
            overflow-y: auto;
            background: #fafafa;
        }

        .welcome-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--dark) 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(26, 71, 42, 0.15);
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path fill="%23d4af37" opacity="0.1" d="M20,20 C40,0 60,0 80,20 C100,40 100,60 80,80 C60,100 40,100 20,80 C0,60 0,40 20,20 Z"/></svg>');
            background-size: contain;
        }

        .welcome-banner h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 8px;
            position: relative;
        }

        .welcome-banner p {
            opacity: 0.9;
            font-size: 16px;
            max-width: 600px;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            transition: all 0.4s ease;
            border: 1px solid #f0f0f0;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--secondary);
        }

        .stat-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 28px;
            background: rgba(212, 175, 55, 0.1);
            color: var(--secondary);
        }

        .stat-card:nth-child(2) .stat-icon {
            background: rgba(46, 139, 87, 0.1);
            color: var(--success);
        }

        .stat-card:nth-child(3) .stat-icon {
            background: rgba(139, 69, 19, 0.1);
            color: var(--accent);
        }

        .stat-card:nth-child(4) .stat-icon {
            background: rgba(178, 34, 34, 0.1);
            color: var(--danger);
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--primary);
        }

        .stat-info p {
            font-size: 15px;
            color: var(--gray);
        }

        .content-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 30px;
            overflow: hidden;
            border: 1px solid #f0f0f0;
        }

        .section-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fdfdfd;
        }

        .section-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            color: var(--primary);
        }

        .section-header a {
            color: var(--secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .section-header a i {
            margin-left: 5px;
            transition: transform 0.3s;
        }

        .section-header a:hover {
            text-decoration: underline;
        }

        .section-header a:hover i {
            transform: translateX(3px);
        }

        .section-content {
            padding: 25px;
        }

        .order-list {
            list-style: none;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
            border-bottom: 1px solid var(--gray-light);
            transition: all 0.3s;
        }

        .order-item:hover {
            background: #fafafa;
            padding-left: 10px;
            padding-right: 10px;
            margin: 0 -10px;
            border-radius: 8px;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-info h4 {
            font-size: 16px;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .order-info p {
            font-size: 14px;
            color: var(--gray);
        }

        .order-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(218, 165, 32, 0.1);
            color: var(--warning);
            border: 1px solid rgba(218, 165, 32, 0.3);
        }

        .status-completed {
            background: rgba(46, 139, 87, 0.1);
            color: var(--success);
            border: 1px solid rgba(46, 139, 87, 0.3);
        }

        .status-processing {
            background: rgba(26, 71, 42, 0.1);
            color: var(--primary);
            border: 1px solid rgba(26, 71, 42, 0.3);
        }

        /* ESTILOS CORRIGIDOS PARA OS CARDS DE PRODUTOS */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .product-card {
            border: 1px solid var(--gray-light);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            background: white;
            display: flex;
            flex-direction: column;
            height: 380px;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
            border-color: rgba(212, 175, 55, 0.4);
        }

        .product-image {
            height: 200px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid var(--gray-light);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.4s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-info h4 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--primary);
            font-family: 'Playfair Display', serif;
        }

        .product-info p {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 15px;
            line-height: 1.5;
            flex-grow: 1;
        }

        .product-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }

        .product-price span {
            font-size: 12px;
            color: var(--success);
            font-weight: 600;
            background: rgba(46, 139, 87, 0.1);
            padding: 5px 12px;
            border-radius: 15px;
            border: 1px solid rgba(46, 139, 87, 0.2);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 240px;
            }
            
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
            }
           
            .sidebar-header h2 span,
            .sidebar-header p,
            .menu-item span {
                display: none;
            }
           
            .menu-item {
                justify-content: center;
                padding: 16px;
                margin: 3px 10px;
                border-radius: 8px;
                border-left: 4px solid transparent;
            }
           
            .menu-item i {
                margin-right: 0;
                font-size: 20px;
            }
           
            .search-bar {
                width: 240px;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
            
            .product-card {
                height: 360px;
            }
            
            .product-image {
                height: 180px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
           
            .sidebar {
                width: 100%;
                height: auto;
            }
           
            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                padding: 15px 0;
            }
           
            .menu-item {
                flex-direction: column;
                padding: 12px 15px;
                min-width: 85px;
                border-left: none;
                border-bottom: 3px solid transparent;
                margin: 0 5px;
            }
           
            .menu-item:hover, .menu-item.active {
                border-left: none;
                border-bottom: 3px solid var(--secondary);
                transform: translateY(-3px);
            }
           
            .menu-item i {
                margin-right: 0;
                margin-bottom: 6px;
                font-size: 20px;
            }
           
            .menu-divider {
                display: none;
            }
           
            .product-grid {
                grid-template-columns: 1fr;
            }
           
            .user-details {
                display: none;
            }
            
            .top-bar {
                padding: 15px 20px;
            }
            
            .content-area {
                padding: 20px;
            }
            
            .product-card {
                height: 340px;
                max-width: 320px;
                margin: 0 auto;
            }
            
            .product-image {
                height: 160px;
            }
        }

        @media (max-width: 480px) {
            .product-card {
                height: 320px;
            }
            
            .product-image {
                height: 150px;
            }
            
            .product-info {
                padding: 15px;
            }
            
            .product-info h4 {
                font-size: 16px;
            }
            
            .product-price {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
               <img src="logo.png" alt="Logo" style="height: 270px">
            </div>
           
            <div class="sidebar-menu">
                <a href="{{route('paris6')}}" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Página Inicial</span>
                </a>
                <a href="{{route('cardapio')}}" class="menu-item">
                    <i class="fas fa-concierge-bell"></i>
                    <span>Cardápio</span>
                </a>
                <a href="{{route('cardapio')}}" class="menu-item">
                    <i class="fas fa-utensils"></i>
                    <span>Cardápio do Dia</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Clientes</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-pie"></i>
                    <span>Analytics</span>
                </a>
               
                <div class="menu-divider"></div>
               
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Ajuda & Suporte</span>
                </a>
            </div>
        </div>
       
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Pesquisar...">
                </div>
               
                <div class="user-menu">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </div>
                   
                    <div class="user-info" id="userMenuToggle">
                        <div class="user-avatar">
                            @auth
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            @else
                                GU
                            @endauth
                        </div>
                        <div class="user-details">
                            <h4>
                                @auth
                                    {{ Auth::user()->name }}
                                @else
                                    Visitante
                                @endauth
                            </h4>
                            <p>
                                @auth
                                    {{ Auth::user()->email }}
                                @else
                                    Não logado
                                @endauth
                            </p>
                        </div>
                        <i class="fas fa-chevron-down" style="margin-left: 10px; color: var(--gray);"></i>
                    </div>
                   
                    <!-- Dropdown Menu -->
                    <div class="dropdown-menu" id="userDropdown">
                        <a href="#" class="dropdown-item" id="profileBtn">
                            <i class="fas fa-user"></i>
                            <span>Meu Perfil</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Configurações</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item" style="background: none; border: none; width: 100%; text-align: left;">
                                    <i class="fas fa-sign-out-alt"></i> Sair
                                </button>
                            </form>
                        </li>
                    </div>
                </div>
            </div>
           
            <!-- Content Area -->
            <div class="content-area">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <h1>
                        @auth
                            Bem-vindo, {{ Auth::user()->name }}!
                        @else
                            Bem-vindo, Chef Laurent!
                        @endauth
                    </h1>
                    <p>Hoje é <span id="currentDate"></span>. Aqui está o resumo do seu estabelecimento.</p>
                </div>
               
               
                <!-- Recent Reservations Section -->
                <div class="content-section">
                    <div class="section-header">
                        <h3>Reservas Recentes</h3>
                        <a href="#">Ver Todas <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="section-content">
                        <ul class="order-list">
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Reserva #0128</h4>
                                    <p>Sr. Dubois • 4 pessoas • 20:00</p>
                                </div>
                                <span class="order-status status-completed">Confirmada</span>
                            </li>
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Reserva #0127</h4>
                                    <p>Sra. Laurent • 2 pessoas • 19:30</p>
                                </div>
                                <span class="order-status status-processing">Em Espera</span>
                            </li>
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Reserva #0126</h4>
                                    <p>Família Moreau • 6 pessoas • 21:00</p>
                                </div>
                                <span class="order-status status-pending">A Confirmar</span>
                            </li>
                            <li class="order-item">
                                <div class="order-info">
                                    <h4>Reserva #0125</h4>
                                    <p>Sr. e Sra. Bernard • 2 pessoas • 20:30</p>
                                </div>
                                <span class="order-status status-completed">Confirmada</span>
                            </li>
                        </ul>
                    </div>
                </div>
               
                <!-- Menu Highlights Section -->
                <div class="content-section">
                    <div class="section-header">
                        <h3>Especialidades do Chef</h3>
                        <a href="#">Ver Cardápio Completo <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="section-content">
                        <div class="product-grid">
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="https://feed.continente.pt/media/td3oqfsb/magret-de-pato-laranja.jpg" alt="Pato à Laranja">
                                </div>
                                <div class="product-info">
                                    <h4>Pato à Laranja</h4>
                                    <p>Magret de pato, molho de laranja, gratinado</p>
                                    <div class="product-price">€ 32 <span>Popular</span></div>
                                </div>
                            </div>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="https://claudia.abril.com.br/wp-content/uploads/2020/02/receita-bouillabaisse.jpg?quality=70&strip=info&w=620" alt="Bouillabaisse">
                                </div>
                                <div class="product-info">
                                    <h4>Bouillabaisse</h4>
                                    <p>Sopa de peixes mediterrânea, croutons</p>
                                    <div class="product-price">€ 28 <span>Novo</span></div>
                                </div>
                            </div>
                            
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="https://docesdatia.com.br/wp-content/uploads/2024/06/Creme-Brulee-com-Frutas-Vermelhas.webp" alt="Crème Brûlée">
                                </div>
                                <div class="product-info">
                                    <h4>Crème Brûlée</h4>
                                    <p>Creme de baunilha, caramelo crocante, frutas vermelhas</p>
                                     <div class="product-price">€ 12 <span>Em Alta</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set current date in Portuguese
        const currentDate = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const formattedDate = currentDate.toLocaleDateString('pt-BR', options);
        document.getElementById('currentDate').textContent = formattedDate;

        // Toggle dropdown menu
        document.getElementById('userMenuToggle').addEventListener('click', function() {
            document.getElementById('userDropdown').classList.toggle('active');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const toggle = document.getElementById('userMenuToggle');
            
            if (!toggle.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>