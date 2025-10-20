
  @extends('layout.nav')

@section('title', 'Reserva')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <h2 class="h3">Últimas Notícias</h2>
        <span class="date-badge"><i class="bi bi-calendar-event me-1"></i> {{ date('d/m/Y') }}</span>
    </div>

    <div class="news-grid">
        @foreach ($reservas as $n)
        <div class="news-card">
            <img src="https://images.unsplash.com/photo-1588681664899-f142ff2dc9b1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                 alt="{{$n->titulo}}" class="news-img">
            <div class="news-content">
                <span class="news-tag">{{$n->Nome Completo}}</span>
                <h3 class="news-title">{{$n->E-mail}}</h3>
                <p class="news-excerpt">{{ $n->Telefone }}</p>
                <div class="news-meta">
                    <span><i class="bi bi-person-circle me-1"></i> {{$n->autor}}</span>
                    <span><i class="bi bi-clock me-1"></i>h ago</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Georgia', serif;
    }
    
    .date-badge {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 0.35rem 0.65rem;
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    /* News Grid */
    .news-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 50px;
    }
    
    .news-card {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    .news-img {
        height: 200px;
        width: 100%;
        object-fit: cover;
    }
    
    .news-content {
        padding: 20px;
    }
    
    .news-tag {
        display: inline-block;
        background-color: #2c3e50;
        color: white;
        padding: 3px 10px;
        border-radius: 5px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .news-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        color: #2c3e50;
    }
    
    .news-excerpt {
        color: #6c757d;
        margin-bottom: 15px;
        line-height: 1.6;
    }
    
    .news-meta {
        display: flex;
        justify-content: space-between;
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .news-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .news-title {
            font-size: 1.3rem;
        }
    }
    :root {
            --primary: #fee503;     /* Azul vibrante */
            --secondary: #ee16d9;   /* Preto */
            --dark: #140369;        /* Quase preto */
            --light: #060652;       /* Branco suave */
            --accent: #0d360f;      /* Amarelo ouro */
            --gray: #8E8E93;        /* Cinza */
        }
       
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
       
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap');
       
        body {
            background-color: var(--light);
            color: var(--secondary);
            line-height: 1.6;
        }
       
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
       
        /* Header */
        header {
            background: linear-gradient(135deg, var(--secondary), var(--dark));
            color: white;
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
       
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
       
        .logo {
            font-size: 2rem;
            font-weight: 900;
            text-transform: uppercase;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
       
        .logo span {
            color: var(--primary);
        }
       
        .logo i {
            margin-right: 10px;
            color: var(--accent);
        }
       
        .nav-links {
            display: flex;
            gap: 25px;
        }
       
        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            position: relative;
        }
       
        .nav-links a:hover {
            color: var(--accent);
        }
       
        .nav-links a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--accent);
            transition: width 0.3s;
        }
       
        .nav-links a:hover::after {
            width: 100%;
        }
       
        .mobile-menu {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }
       
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1770&q=80') no-repeat center center/cover;
            height: 500px;
            display: flex;
            align-items: center;
            color: white;
            margin-bottom: 40px;
        }
       
        .hero-content {
            max-width: 600px;
        }
       
        .hero-tag {
            background-color: var(--primary);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }
       
        .hero-title {
            font-size: 3rem;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
       
        .hero-text {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
       
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
       
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
       
        .btn-primary:hover {
            background-color: #E64A19;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
       
        /* Main Content */
        .main-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--secondary);
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }
       
        .main-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }
       
        /* News Grid */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
       
        .news-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
       
        .news-card:hover {
             transform: scale(1.03);
        }
       
        .news-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }
       
        .news-content {
            padding: 20px;
        }
       
        .news-tag {
            display: inline-block;
            background-color: var(--secondary);
            color: white;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
       
        .news-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--dark);
        }
       
        .news-excerpt {
            color: var(--gray);
            margin-bottom: 15px;
        }
       
        .news-meta {
            display: flex;
            justify-content: space-between;
            color: var(--gray);
            font-size: 0.9rem;
        }
       
        /* Featured News */
        .featured-news {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 50px;
        }
       
        .main-featured {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            height: 500px;
        }
       
        .main-featured img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
       
        .main-featured-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 30px;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
        }
       
        .main-featured-tag {
            background-color: var(--primary);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
       
        .main-featured-title {
            font-size: 2.2rem;
            font-weight: 900;
            margin-bottom: 15px;
            line-height: 1.3;
        }
       
        .main-featured-excerpt {
            margin-bottom: 20px;
            opacity: 0.9;
        }
       
        .secondary-featured {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
       
        .secondary-card {
            display: flex;
            gap: 15px;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
       
        .secondary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
       
        .secondary-card img {
            width: 120px;
            height: 100%;
            object-fit: cover;
        }
       
        .secondary-content {
            padding: 15px;
        }
       
        .secondary-tag {
            font-size: 0.7rem;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
       
        .secondary-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
       
        /* Newsletter */
        .newsletter {
            background: linear-gradient(135deg, var(--secondary), var(--dark));
            color: white;
            padding: 50px 0;
            margin-bottom: 50px;
            border-radius: 10px;
            text-align: center;
        }
       
        .newsletter-title {
            font-size: 2rem;
            font-weight: 900;
            margin-bottom: 20px;
        }
       
        .newsletter-text {
            max-width: 600px;
            margin: 0 auto 30px;
            opacity: 0.9;
        }
       
        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
        }
       
        .newsletter-input {
            flex: 1;
            padding: 15px;
            border: none;
            border-radius: 30px 0 0 30px;
            font-size: 1rem;
        }
       
        .newsletter-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0 30px;
            border-radius: 0 30px 30px 0;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
       
        .newsletter-btn:hover {
            background-color: #E64A19;
        }
       
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 50px 0 20px;
        }
       
        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
       
        .footer-logo {
            font-size: 1.8rem;
            font-weight: 900;
            margin-bottom: 20px;
            display: block;
        }
       
        .footer-logo span {
            color: var(--primary);
        }
       
        .footer-about {
            opacity: 0.8;
            margin-bottom: 20px;
        }
       
        .social-links {
            display: flex;
            gap: 15px;
        }
       
        .social-links a {
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s;
        }
       
        .social-links a:hover {
            color: var(--accent);
        }
       
        .footer-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--accent);
        }
       
        .footer-links {
            list-style: none;
        }
       
        .footer-links li {
            margin-bottom: 10px;
        }
       
        .footer-links a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: all 0.3s;
        }
       
        .footer-links a:hover {
            opacity: 1;
            color: var(--primary);
            padding-left: 5px;
        }
       
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            opacity: 0.7;
            font-size: 0.9rem;
        }
       
        /* Responsive */
        @media (max-width: 992px) {
            .featured-news {
                grid-template-columns: 1fr;
            }
           
            .main-featured {
                height: 400px;
            }
        }
       
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
           
            .mobile-menu {
                display: block;
            }
           
            .hero-title {
                font-size: 2.5rem;
            }
           
            .main-title {
                font-size: 2rem;
            }
        }
       
        @media (max-width: 576px) {
            .hero {
                height: 400px;
            }
           
            .hero-title {
                font-size: 2rem;
            }
           
            .newsletter-form {
                flex-direction: column;
            }
           
            .newsletter-input {
                border-radius: 30px;
                margin-bottom: 10px;
            }
           
            .newsletter-btn {
                border-radius: 30px;
                padding: 15px;
                position:center;
            }
        }
</style>

<!-- Adicione os links para Bootstrap Icons se ainda não estiverem incluídos no seu layout -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

 
   @endforeach
</div>
