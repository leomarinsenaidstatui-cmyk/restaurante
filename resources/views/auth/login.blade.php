<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Login - Le Jardin d'Élégance</title>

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

            .login-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                padding: 20px;
            }

            .login-container::before {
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

            .login-content {
                display: flex;
                max-width: 1100px; /* Reduzido de 1200px */
                width: 95%; /* Alterado de 100% para 95% */
                max-height: 90vh; /* Limita a altura máxima */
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
                background: linear-gradient(135deg, var(--vermelho-escuro) 0%, var(--marrim) 100%);
                padding: 40px 30px; /* Reduzido de 60px 40px */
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

            .logo {
                font-size: 3.5rem; /* Reduzido de 4rem */
                color: var(--dourado);
                margin-bottom: 15px; /* Reduzido de 20px */
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
                z-index: 2;
            }

            .restaurant-name {
                font-family: 'Cinzel', serif;
                font-size: 2.5rem; /* Reduzido de 3rem */
                font-weight: 700;
                color: var(--dourado);
                margin-bottom: 10px; /* Reduzido de 15px */
                letter-spacing: 3px;
                text-transform: uppercase;
                z-index: 2;
            }

            .restaurant-subtitle {
                font-size: 1.1rem; /* Reduzido de 1.3rem */
                font-style: italic;
                color: var(--bege);
                margin-bottom: 30px; /* Reduzido de 40px */
                max-width: 400px;
                line-height: 1.5; /* Reduzido de 1.6 */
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
                margin-bottom: 15px; /* Reduzido de 20px */
                font-size: 1rem; /* Reduzido de 1.1rem */
            }

            .feature-list i {
                color: var(--dourado);
                margin-right: 12px; /* Reduzido de 15px */
                font-size: 1.1rem; /* Reduzido de 1.3rem */
                width: 20px; /* Reduzido de 25px */
            }

            .login-section {
                flex: 1;
                padding: 40px 35px; /* Reduzido de 60px 50px */
                display: flex;
                flex-direction: column;
                justify-content: center;
                overflow-y: auto; /* Adiciona scroll se necessário */
            }

            .login-header {
                text-align: center;
                margin-bottom: 30px; /* Reduzido de 40px */
            }

            .login-title {
                font-family: 'Cinzel', serif;
                font-size: 2rem; /* Reduzido de 2.5rem */
                font-weight: 600;
                color: var(--dourado);
                margin-bottom: 8px; /* Reduzido de 10px */
                letter-spacing: 2px;
            }

            .login-subtitle {
                color: var(--bege);
                font-size: 1rem; /* Reduzido de 1.1rem */
                opacity: 0.8;
            }

            .form-group {
                margin-bottom: 20px; /* Reduzido de 25px */
                position: relative;
            }

            .form-label {
                display: block;
                margin-bottom: 6px; /* Reduzido de 8px */
                color: var(--dourado);
                font-weight: 600;
                font-size: 1rem; /* Reduzido de 1.1rem */
            }

            .input-container {
                position: relative;
                display: flex;
                align-items: center;
            }

            .input-icon {
                position: absolute;
                left: 12px; /* Reduzido de 15px */
                color: var(--dourado);
                font-size: 1.1rem; /* Reduzido de 1.2rem */
                z-index: 2;
            }

            .form-input {
                width: 100%;
                padding: 12px 12px 12px 40px; /* Reduzido de 15px */
                background: rgba(255, 255, 255, 0.05);
                border: 2px solid rgba(212, 175, 55, 0.3);
                border-radius: 10px;
                color: var(--bege);
                font-size: 0.95rem; /* Reduzido de 1rem */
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

            .remember-forgot {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 20px 0; /* Reduzido de 25px */
            }

            .remember-me {
                display: flex;
                align-items: center;
            }

            .remember-me input {
                margin-right: 8px; /* Reduzido de 10px */
                accent-color: var(--dourado);
                width: 16px; /* Reduzido de 18px */
                height: 16px; /* Reduzido de 18px */
            }

            .remember-me label {
                color: var(--bege);
                font-size: 0.9rem; /* Reduzido de 0.95rem */
            }

            .forgot-password {
                color: var(--dourado);
                text-decoration: none;
                font-size: 0.9rem; /* Reduzido de 0.95rem */
                transition: color 0.3s ease;
            }

            .forgot-password:hover {
                color: var(--dourado-claro);
                text-decoration: underline;
            }

            .login-button {
                width: 100%;
                padding: 14px; /* Reduzido de 16px */
                background: linear-gradient(135deg, var(--dourado), var(--dourado-escuro));
                border: none;
                border-radius: 10px;
                color: var(--preto);
                font-family: 'Cinzel', serif;
                font-size: 1.1rem; /* Reduzido de 1.2rem */
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 8px; /* Reduzido de 10px */
                letter-spacing: 1px;
            }

            .login-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
                background: linear-gradient(135deg, var(--dourado-claro), var(--dourado));
            }

            .register-link {
                text-align: center;
                margin-top: 25px; /* Reduzido de 30px */
                color: var(--bege);
                font-size: 0.95rem; /* Reduzido de 1rem */
            }

            .register-link a {
                color: var(--dourado);
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }

            .register-link a:hover {
                color: var(--dourado-claro);
                text-decoration: underline;
            }

            .alert {
                padding: 12px; /* Reduzido de 15px */
                border-radius: 10px;
                margin-bottom: 15px; /* Reduzido de 20px */
                border-left: 4px solid;
                font-weight: 600;
                font-size: 0.9rem; /* Redicionado para manter proporção */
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
                margin: 8px 0 0 0; /* Reduzido de 10px */
            }

            .errors-list li {
                color: #dc3545;
                font-size: 0.85rem; /* Reduzido de 0.9rem */
                margin-bottom: 4px; /* Reduzido de 5px */
                padding-left: 8px; /* Reduzido de 10px */
                border-left: 2px solid #dc3545;
            }

            .ornament {
                position: absolute;
                width: 150px; /* Reduzido de 200px */
                height: 150px; /* Reduzido de 200px */
                opacity: 0.05;
                z-index: 1;
            }

            .ornament-1 {
                top: -40px; /* Reduzido de -50px */
                right: -40px; /* Reduzido de -50px */
                background: radial-gradient(circle, var(--dourado) 0%, transparent 70%);
            }

            .ornament-2 {
                bottom: -40px; /* Reduzido de -50px */
                left: -40px; /* Reduzido de -50px */
                background: radial-gradient(circle, var(--vermelho) 0%, transparent 70%);
            }

            @media (max-width: 968px) {
                .login-content {
                    flex-direction: column;
                    max-width: 500px;
                    max-height: 95vh; /* Ajuste para mobile */
                }
                
                .brand-section {
                    padding: 30px 25px; /* Reduzido ainda mais para mobile */
                }
                
                .login-section {
                    padding: 30px 25px; /* Reduzido ainda mais para mobile */
                }
                
                .restaurant-name {
                    font-size: 2.2rem; /* Ajustado de 2.5rem */
                }
            }

            @media (max-width: 480px) {
                .login-container {
                    padding: 10px;
                }
                
                .login-content {
                    width: 100%;
                    max-height: 98vh; /* Ajuste para telas muito pequenas */
                }
                
                .restaurant-name {
                    font-size: 1.8rem; /* Ajustado de 2rem */
                }
                
                .login-title {
                    font-size: 1.7rem; /* Ajustado de 2rem */
                }
                
                .remember-forgot {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px; /* Reduzido de 15px */
                }
                
                .brand-section, .login-section {
                    padding: 25px 20px; /* Reduzido ainda mais */
                }
            }

            /* Adicionando media query para telas muito altas */
            @media (min-height: 900px) {
                .login-content {
                    max-height: 800px; /* Limita a altura máxima em telas muito altas */
                }
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-content">
                <!-- Brand Section -->
                <div class="brand-section">
                    <div class="ornament ornament-1"></div>
                    <div class="ornament ornament-2"></div>
                    
                   <img src="logo.png" alt="">
                    
                </div>

                <!-- Login Section -->
                <div class="login-section">
                    <div class="login-header">
                        <h2 class="login-title">ACESSE SUA CONTA</h2>
                        <p class="login-subtitle">Bem-vindo de volta ao Le Jardin d'Élégance</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="form-group">
                            <label class="form-label" for="email">E-mail</label>
                            <div class="input-container">
                                <i class="input-icon fas fa-envelope"></i>
                                <input type="email" id="email" class="form-input" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="seu@email.com" />
                            </div>
                            @if ($errors->has('email'))
                                <ul class="errors-list">
                                    @foreach ($errors->get('email') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label" for="password">Senha</label>
                            <div class="input-container">
                                <i class="input-icon fas fa-lock"></i>
                                <input type="password" id="password" class="form-input" name="password" required autocomplete="current-password" placeholder="Sua senha" />
                            </div>
                            @if ($errors->has('password'))
                                <ul class="errors-list">
                                    @foreach ($errors->get('password') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="remember-forgot">
                            <div class="remember-me">
                                <input id="remember_me" type="checkbox" name="remember">
                                <label for="remember_me">Manter conectado</label>
                            </div>
                            
                            @if (Route::has('password.request'))
                                <a class="forgot-password" href="{{ route('password.request') }}">
                                    Esqueceu sua senha?
                                </a>
                            @endif
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="login-button">
                            <i class="fas fa-sign-in-alt"></i> ENTRAR
                        </button>

                        <!-- Register Link -->
                        <div class="register-link">
                            <p>Não tem uma conta? <a href="{{ route('register') }}">Cadastre-se</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>