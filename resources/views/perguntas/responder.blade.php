<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>✨ Quiz da Disney ✨</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">

    <style>
        /* Fundo azul mágico */
        body {
            background: linear-gradient(180deg, #4b7fff 0%, #b8d9ff 100%);
            background-attachment: fixed;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }

        /* Brilhos flutuantes animados */
        .sparkles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: 1;
        }

        .sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            opacity: 0.8;
            animation: twinkle 4s infinite ease-in-out;
        }

        @keyframes twinkle {
            0% {
                transform: translateY(0) scale(1);
                opacity: 0.8;
            }

            50% {
                opacity: 0.2;
            }

            100% {
                transform: translateY(-800px) scale(1.3);
                opacity: 0;
            }
        }

        /* Título principal (castelo) */
        .castle {
            font-family: 'Cinzel Decorative', cursive;
            font-size: 3rem;
            color: #fff;
            text-shadow: 0 0 25px #ffd700, 0 0 55px #ffffff;
            animation: glow 3s ease-in-out infinite alternate;
            position: relative;
            z-index: 2;
        }

        @keyframes glow {
            from {
                text-shadow: 0 0 20px #fff, 0 0 40px #ffd700;
            }

            to {
                text-shadow: 0 0 35px #fff, 0 0 70px #ffcc33;
            }
        }

        p {
            position: relative;
            z-index: 2;
            color: #eef6ff;
            font-size: 1.1rem;
        }

        /* Cards das perguntas */
        .card {
            border: 3px solid #ffd86b;
            border-radius: 20px;
            background: linear-gradient(135deg, #e2f0ff 0%, #c7dcff 100%);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
            color: #003366;
            position: relative;
            z-index: 2;
        }

        .card:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(255, 255, 255, 0.2);
        }

        h2 {
            font-weight: 600;
            color: #002b80;
        }

        /* Opções */
        .form-check-label {
            cursor: pointer;
            border-radius: 10px;
            padding: 6px 10px;
            transition: all 0.2s ease;
        }

        .form-check-label:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .form-check-input {
            accent-color: #005eff;
            transform: scale(1.3);
        }

        /* Botão encantado */
        button.btn {
            background: linear-gradient(45deg, #66a3ff, #99c2ff);
            border: none;
            border-radius: 40px;
            padding: 12px 35px;
            font-weight: bold;
            color: #002b80;
            font-size: 1.2rem;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.6);
            transition: all 0.3s;
            z-index: 2;
            position: relative;
        }

        button.btn:hover {
            transform: scale(1.07);
            background: linear-gradient(45deg, #80b3ff, #b3d1ff);
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.9);
        }
    </style>

    <link
        href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Poppins:wght@400;600&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Brilhinhos -->
    <div class="sparkles"></div>

    <div class="container mt-5 text-center">
        <div class="castle">✨ Quiz da Disney ✨</div>
        <p>Mostre que você é um verdadeiro fã dos clássicos encantados! ✨</p>

        <form method="POST" action="{{ route('quizz.responder') }}">
            @csrf
            @foreach ($perguntas as $pergunta)
                <div class="card mb-4 p-4">
                    <h2>{{ $pergunta->texto }}</h2>

                    <div class="text-start mt-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="{{ $pergunta->id }}"
                                id="opcao1_{{ $pergunta->id }}" value="A">
                            <label class="form-check-label"
                                for="opcao1_{{ $pergunta->id }}">{{ $pergunta->opcao_a }}</label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="{{ $pergunta->id }}"
                                id="opcao2_{{ $pergunta->id }}" value="B">
                            <label class="form-check-label"
                                for="opcao2_{{ $pergunta->id }}">{{ $pergunta->opcao_b }}</label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="{{ $pergunta->id }}"
                                id="opcao3_{{ $pergunta->id }}" value="C">
                            <label class="form-check-label"
                                for="opcao3_{{ $pergunta->id }}">{{ $pergunta->opcao_c }}</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="{{ $pergunta->id }}"
                                id="opcao4_{{ $pergunta->id }}" value="D">
                            <label class="form-check-label"
                                for="opcao4_{{ $pergunta->id }}">{{ $pergunta->opcao_d }}</label>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-center mt-4">
                <button class="btn btn-lg">✨ Enviar Respostas ✨</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>

    <!-- Script para criar brilhinhos aleatórios -->
    <script>
        const container = document.querySelector('.sparkles');
        for (let i = 0; i < 60; i++) {
            const sparkle = document.createElement('div');
            sparkle.classList.add('sparkle');
            sparkle.style.left = Math.random() * 100 + 'vw';
            sparkle.style.top = Math.random() * 100 + 'vh';
            sparkle.style.animationDuration = (3 + Math.random() * 3) + 's';
            sparkle.style.animationDelay = Math.random() * 5 + 's';
            container.appendChild(sparkle);
        }
    </script>
</body>

</html>
