<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Reserva - Le Jardin d'Élégance</title>
    <style>
        :root {
            --dourado: #D4AF37;
            --dourado-escuro: #B8941F;
            --dourado-claro: #E8C874;
            --marrom-escuro: #1a472a;
        }
        
        body {
            font-family: 'Playfair Display', serif;
            background: linear-gradient(rgba(0, 49, 19, 0.8), rgba(0, 60, 7, 0.707)), url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            min-height: 100vh;
            padding: 20px;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 40px 20px;
            width: 100%;
        }

        .reservation-section {
            padding: 60px 50px;
            background: rgba(26, 26, 26, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 2px solid rgba(212, 175, 55, 0.4);
            text-align: center;
        }

        .section-title {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            padding-bottom: 15px;
            color: var(--dourado);
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 3px;
            background-color: var(--dourado);
        }

        .warning-box {
            background: rgba(178, 34, 34, 0.25);
            border: 1px solid rgba(178, 34, 34, 0.6);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 35px;
            text-align: center;
            font-size: 1.1rem;
            color: #f8d7da;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .warning-box strong {
            color: #ff6b6b;
            font-size: 1.3rem;
            display: block;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid rgba(212, 175, 55, 0.3);
            padding: 14px 18px;
            margin-bottom: 25px;
            background-color: rgba(255, 255, 255, 0.95);
            width: 100%;
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            text-align: center;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            display: block;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
            outline: none;
            border-color: var(--dourado);
        }

        .form-control:disabled {
            background-color: rgba(255, 255, 255, 0.8);
            color: #555;
            cursor: not-allowed;
            border-color: rgba(212, 175, 55, 0.2);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: var(--dourado);
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 0;
        }

        .col-md-6 {
            flex: 0 0 calc(50% - 20px);
            min-width: 300px;
        }

        .col-12 {
            flex: 0 0 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        .btn-danger {
            background: linear-gradient(135deg, #b22222, #8b0000);
            color: white;
            border: none;
            padding: 18px 50px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 17px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
            box-shadow: 
                0 8px 25px rgba(178, 34, 34, 0.4),
                0 4px 10px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.4),
                inset 0 -2px 0 rgba(0, 0, 0, 0.2);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            cursor: pointer;
            width: auto;
            min-width: 300px;
            margin-top: 30px;
            display: inline-block;
        }

        .btn-danger::before {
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

        .btn-danger:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 
                0 15px 30px rgba(178, 34, 34, 0.5),
                0 8px 15px rgba(0, 0, 0, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.5),
                inset 0 -2px 0 rgba(0, 0, 0, 0.2);
            background: linear-gradient(135deg, #c82333, #a71e2a);
        }

        .btn-danger:hover::before {
            left: 100%;
        }

        .btn-danger:active {
            transform: translateY(1px) scale(0.98);
            box-shadow: 
                0 4px 15px rgba(178, 34, 34, 0.4),
                0 2px 5px rgba(0, 0, 0, 0.15),
                inset 0 1px 0 rgba(255, 255, 255, 0.3),
                inset 0 -1px 0 rgba(0, 0, 0, 0.2);
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }
            
            .container {
                padding: 20px 15px;
            }
            
            .reservation-section {
                padding: 40px 25px;
            }
            
            .section-title {
                font-size: 1.8rem;
                margin-bottom: 2rem;
            }
            
            .col-md-6 {
                flex: 0 0 100%;
                min-width: auto;
            }
            
            .form-control {
                padding: 12px 15px;
                max-width: 100%;
            }
            
            .btn-danger {
                width: 100%;
                min-width: auto;
            }
        }

        @media (max-width: 480px) {
            .reservation-section {
                padding: 30px 20px;
            }
            
            .section-title {
                font-size: 1.6rem;
            }
            
            .warning-box {
                padding: 20px;
                font-size: 1rem;
            }
            
            .btn-danger {
                padding: 16px 30px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <section class="reservation-section">
            <h2 class="section-title">Informações da Reserva</h2>
            
            <form action="{{route('apaga_formulario')}}" method="POST">
                @csrf
                <input type="text" id="id" name="id" hidden value="{{$reserva->id}}">
                
                <div class="warning-box">
                    <strong>Atenção!</strong> Esta ação não pode ser desfeita. Você está prestes a deletar permanentemente esta reserva.
                </div>

                <div class="form-group">
                    <label for="name">Nome completo</label>
                    <input type="text" name="name" disabled value="{{ $reserva->name }}" id="name" class="form-control" placeholder="Nome completo" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" name="email" disabled value="{{ $reserva->email }}" id="email" class="form-control" placeholder="E-mail" required>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">Telefone</label>
                            <input type="text" name="phone" disabled value="{{ $reserva->phone }}" id="phone" class="form-control" placeholder="Telefone" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="guests">Número de pessoas</label>
                            <input type="number" name="guests" disabled value="{{ $reserva->guests }}" id="guests" class="form-control" placeholder="Número de pessoas" min="1" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="date">Data</label>
                            <input type="date" name="date" disabled value="{{ $reserva->date }}" id="date" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="time">Hora</label>
                            <input type="time" name="time" disabled value="{{ $reserva->time }}" id="time" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="note">Observações especiais</label>
                    <textarea name="note" id="note" disabled class="form-control" placeholder="Observações especiais" rows="4">{{ $reserva->observacoes_especiais }}</textarea>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn-danger">Deletar Reserva Permanentemente</button>
                </div>
            </form>
        </section>
    </div>
</body>
</html>