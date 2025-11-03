<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resultado do Quizz Disney</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(180deg, #a3d5ff, #1a237e);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        /* brilhos mágicos subindo */
        .sparkle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: radial-gradient(white, rgba(255, 255, 255, 0));
            border-radius: 50%;
            opacity: 0;
            animation: sparkleAnim 2s ease-out forwards;
        }

        @keyframes sparkleAnim {
            0% {
                opacity: 1;
                transform: translateY(0) scale(0.8);
            }

            50% {
                opacity: 1;
                transform: translateY(-150px) scale(1.5);
            }

            100% {
                opacity: 0;
                transform: translateY(-300px) scale(0.5);
            }
        }

        .container {
            position: relative;
            z-index: 2;
        }

        .card {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            backdrop-filter: blur(10px);
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.4);
        }

        .btn-disney {
            background-color: #2196f3;
            border: none;
            color: white;
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-disney:hover {
            background-color: #0d47a1;
            transform: scale(1.05);
        }

        h1,
        h2,
        p {
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
        }
    </style>
</head>

<body>

    <div class="container mt-5 text-center">
        <h1>🏰 Resultado do quiz da Disney ✨</h1>

        <div class="card mt-4 p-4">
            <div class="card-body">
                <h2 class="card-title">Sua Pontuação: {{ $pontuacao }}</h2>

                @php
                    if ($pontuacao <= 3) {
                        $mensagem =
                            '🐭 Parece que o Mickey ainda quer te ensinar um pouquinho mais! A jornada mágica está só começando!';
                    } elseif ($pontuacao <= 6) {
                        $mensagem =
                            '🧚 Sua varinha brilhou! Continue acreditando — como a Cinderela acreditou nos seus sonhos!';
                    } elseif ($pontuacao <= 9) {
                        $mensagem = '💫 Que encanto! Você já brilha como uma estrela do castelo encantado!';
                    } elseif ($pontuacao <= 12) {
                        $mensagem =
                            '🏰 Uau! Você é quase um verdadeiro príncipe ou princesa Disney — o reino aplaude sua magia!';
                    } elseif ($pontuacao <= 14) {
                        $mensagem = '👑 Espetacular! Você domina o mundo Disney melhor que o próprio Mickey!';
                    } else {
                        $mensagem =
                            '🌟 Incrível! Você atingiu o nível máximo da magia Disney — O Mickey está orgulhoso de você';
                    }
                @endphp

                <p class="mt-3 fs-5">{{ $mensagem }}</p>

                <a href="{{ route('inicio') }}" class="btn btn-disney mt-3">✨ Jogar Novamente ✨</a>
            </div>
        </div>
    </div>

    <script>
        // cria brilhos mágicos 🌟
        function criarBrilho() {
            const sparkle = document.createElement('div');
            sparkle.classList.add('sparkle');
            document.body.appendChild(sparkle);

            const x = Math.random() * window.innerWidth;
            const y = Math.random() * window.innerHeight;
            sparkle.style.left = `${x}px`;
            sparkle.style.top = `${y}px`;
            sparkle.style.animationDuration = `${1.5 + Math.random()}s`;

            setTimeout(() => sparkle.remove(), 2000);
        }

        // gera brilhos continuamente
        setInterval(criarBrilho, 200);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
