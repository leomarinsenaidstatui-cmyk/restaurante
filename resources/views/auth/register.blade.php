<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Cadastro - Le Jardin d'Élégance</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cinzel:400,600,700|playfair-display:400,500,600" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <style>
            :root {
                --dourado: #D4AF37;
                --dourado-claro: #E8C874;
                --dourado-escuro: #B8941F;
                --vermelho: #8B0000;
                --vermelho-escuro: #5A0000;
                --marrom: #5D4037;
                --marrom-claro: #8D6E63;
                --bege: #F5F5DC;
                --bege-escuro: #E6E6C3;
                --preto: #1A1A1A;
                --branco: #FFFFFF;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body, html {
                height: 100%;
                margin: 0;
                font-family: 'Playfair Display', serif;
                background: linear-gradient(135deg, var(--marrom) 0%, var(--preto) 100%);
                color: var(--bege);
                overflow-x: hidden;
            }

            .register-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                padding: 20px;
            }

            .register-container::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: 
                    radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(139, 0, 0, 0.1) 0%, transparent 50%),
                    url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center;
                background-size: cover;
                opacity: 0.4;
                z-index: 1;
            }

            .register-content {
                display: flex;
                max-width: 1100px;
                width: 95%;
                max-height: 95vh; /* Aumentei um pouco para acomodar mais campos */
                background: rgba(26, 26, 26, 0.85);
                backdrop-filter: blur(20px);
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 
                    0 25px 50px rgba(0, 0, 0, 0.5),
                    inset 0 1px 0 rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(212, 175, 55, 0.3);
                position: relative;
                z-index: 2;
            }

            .brand-section {
                flex: 1;
                background: linear-gradient(135deg, var(--vermelho-escuro) 0%, var(--marrom) 100%);
                padding: 40px 30px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
                position: relative;
                overflow: hidden;
            }

            .brand-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') no-repeat center center;
                background-size: cover;
                opacity: 0.1;
            }

           

            .restaurant-name {
                font-family: 'Cinzel', serif;
                font-size: 2.5rem;
                font-weight: 700;
                color: var(--dourado);
                margin-bottom: 10px;
                letter-spacing: 3px;
                text-transform: uppercase;
                z-index: 2;
            }

            .restaurant-subtitle {
                font-size: 1.1rem;
                font-style: italic;
                color: var(--bege);
                margin-bottom: 30px;
                max-width: 400px;
                line-height: 1.5;
                z-index: 2;
            }

            .feature-list {
                list-style: none;
                text-align: left;
                z-index: 2;
            }

            .feature-list li {
                display: flex;
                align-items: center;
                margin-bottom: 15px;
                font-size: 1rem;
            }

            .feature-list i {
                color: var(--dourado);
                margin-right: 12px;
                font-size: 1.1rem;
                width: 20px;
            }

            .register-section {
                flex: 1;
                padding: 40px 35px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                overflow-y: auto;
            }

            .register-header {
                text-align: center;
                margin-bottom: 30px;
            }

            .register-title {
                font-family: 'Cinzel', serif;
                font-size: 2rem;
                font-weight: 600;
                color: var(--dourado);
                margin-bottom: 8px;
                letter-spacing: 2px;
            }

            .register-subtitle {
                color: var(--bege);
                font-size: 1rem;
                opacity: 0.8;
            }

            .form-group {
                margin-bottom: 20px;
                position: relative;
            }

            .form-label {
                display: block;
                margin-bottom: 6px;
                color: var(--dourado);
                font-weight: 600;
                font-size: 1rem;
            }

            .input-container {
                position: relative;
                display: flex;
                align-items: center;
            }

            .input-icon {
                position: absolute;
                left: 12px;
                color: var(--dourado);
                font-size: 1.1rem;
                z-index: 2;
            }

            .form-input {
                width: 100%;
                padding: 12px 12px 12px 40px;
                background: rgba(255, 255, 255, 0.05);
                border: 2px solid rgba(212, 175, 55, 0.3);
                border-radius: 10px;
                color: var(--bege);
                font-size: 0.95rem;
                transition: all 0.3s ease;
                backdrop-filter: blur(10px);
            }

            .form-input:focus {
                outline: none;
                border-color: var(--dourado);
                box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
                background: rgba(255, 255, 255, 0.08);
            }

            .form-input::placeholder {
                color: rgba(245, 245, 220, 0.6);
            }

            .name-row {
                display: flex;
                gap: 15px;
            }

            .name-row .form-group {
                flex: 1;
            }

            .terms-container {
                display: flex;
                align-items: flex-start;
                margin: 20px 0;
            }

            .terms-container input {
                margin-right: 10px;
                margin-top: 3px;
                accent-color: var(--dourado);
                width: 16px;
                height: 16px;
            }

            .terms-container label {
                color: var(--bege);
                font-size: 0.9rem;
                line-height: 1.4;
            }

            .terms-container a {
                color: var(--dourado);
                text-decoration: none;
            }

            .terms-container a:hover {
                text-decoration: underline;
            }

            .register-button {
                width: 100%;
                padding: 14px;
                background: linear-gradient(135deg, var(--dourado), var(--dourado-escuro));
                border: none;
                border-radius: 10px;
                color: var(--preto);
                font-family: 'Cinzel', serif;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 8px;
                letter-spacing: 1px;
            }

            .register-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
                background: linear-gradient(135deg, var(--dourado-claro), var(--dourado));
            }

            .login-link {
                text-align: center;
                margin-top: 25px;
                color: var(--bege);
                font-size: 0.95rem;
            }

            .login-link a {
                color: var(--dourado);
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }

            .login-link a:hover {
                color: var(--dourado-claro);
                text-decoration: underline;
            }

            .alert {
                padding: 12px;
                border-radius: 10px;
                margin-bottom: 15px;
                border-left: 4px solid;
                font-weight: 600;
                font-size: 0.9rem;
            }

            .alert-success {
                background: rgba(40, 167, 69, 0.1);
                color: #d4edda;
                border-left-color: #28a745;
            }

            .alert-danger {
                background: rgba(220, 53, 69, 0.1);
                color: #f8d7da;
                border-left-color: #dc3545;
            }

            .errors-list {
                list-style: none;
                padding: 0;
                margin: 8px 0 0 0;
            }

            .errors-list li {
                color: #dc3545;
                font-size: 0.85rem;
                margin-bottom: 4px;
                padding-left: 8px;
                border-left: 2px solid #dc3545;
            }
            

            .ornament {
                position: absolute;
                width: 150px;
                height: 150px;
                opacity: 0.05;
                z-index: 1;
            }

            .ornament-1 {
                top: -40px;
                right: -40px;
                background: radial-gradient(circle, var(--dourado) 0%, transparent 70%);
            }

            .ornament-2 {
                bottom: -40px;
                left: -40px;
                background: radial-gradient(circle, var(--vermelho) 0%, transparent 70%);
            }

            @media (max-width: 968px) {
                .register-content {
                    flex-direction: column;
                    max-width: 500px;
                    max-height: 98vh;
                }
                
                .brand-section {
                    padding: 30px 25px;
                }
                
                .register-section {
                    padding: 30px 25px;
                }
                
                .restaurant-name {
                    font-size: 2.2rem;
                }
                
                .name-row {
                    flex-direction: column;
                    gap: 0;
                }
            }

            @media (max-width: 480px) {
                .register-container {
                    padding: 10px;
                }
                
                .register-content {
                    width: 100%;
                    max-height: 99vh;
                }
                
                .restaurant-name {
                    font-size: 1.8rem;
                }
                
                .register-title {
                    font-size: 1.7rem;
                }
                
                .brand-section, .register-section {
                    padding: 25px 20px;
                }
            }

            /* Adicionando media query para telas muito altas */
            @media (min-height: 900px) {
                .register-content {
                    max-height: 850px;
                }
            }
        </style>
    </head>
    <body>
        <div class="register-container">
            <div class="register-content">
                <!-- Brand Section -->
                <div class="brand-section">
                    <div class="ornament ornament-1"></div>
                    <div class="ornament ornament-2"></div>
                    
                    <div class="logo">
                        <i class=""></i>
                    </div>
                    <img src="logo.png" alt="">
                   
                    
                    <ul class="feature-list">
                       
                    </ul>
                </div>

                <!-- Register Section -->
                <div class="register-section">
                    <div class="register-header">
                        <h2 class="register-title" style="margin-top: 30px">CRIAR CONTA</h2>
                        <p class="register-subtitle">Faça parte do Le Jardin d'Élégance</p>
                    </div>

                    <!-- Session Status -->
                

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Name Row -->
                        <div class="name-row">
                            <!-- First Name -->
                            <div class="form-group">
                                <label class="form-label" for="name">Nome</label>
                                <div class="input-container">
                                    <i class="input-icon fas fa-user"></i>
                                    <input type="text" id="name" class="form-input" name="name" value="{{ old('first_name') }}" required autofocus autocomplete="given-name" placeholder="Seu nome" />
                                </div>
                               
                            </div>

                            <!-- Last Name -->
                            
                        </div>

                        <!-- Email Address -->
                        <div class="form-group">
                            <label class="form-label" for="email">E-mail</label>
                            <div class="input-container">
                                <i class="input-icon fas fa-envelope"></i>
                                <input type="email" id="email" class="form-input" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="seu@email.com" />
                            </div>
                           
                        </div>

                        <!-- Phone Number -->
                     

                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label" for="password">Senha</label>
                            <div class="input-container">
                                <i class="input-icon fas fa-lock"></i>
                                <input type="password" id="password" class="form-input" name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres" />
                            </div>
                           
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label class="form-label" for="password_confirmation">Confirmar Senha</label>
                            <div class="input-container">
                                <i class="input-icon fas fa-lock"></i>
                                <input type="password" id="password_confirmation" class="form-input" name="password_confirmation" required autocomplete="new-password" placeholder="Digite a senha novamente" />
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="terms-container">
                            <input id="terms" type="checkbox" name="terms" required>
                            <label for="terms">
                                Concordo com os <a href="#">Termos de Serviço</a> e <a href="#">Política de Privacidade</a> do Le Jardin d'Élégance
                            </label>
                        </div>
                    

                        <!-- Register Button -->
                        <button type="submit" class="register-button">
                            <i class="fas fa-user-plus"></i> CRIAR CONTA
                        </button>

                        <!-- Login Link -->
                        <div class="login-link">
                            <p>Já tem uma conta? <a href="{{ route('login') }}">Faça login</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>