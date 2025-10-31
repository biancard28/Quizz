<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quizz Disney</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('disney.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Poppins", sans-serif;
            color: white;
            text-align: center;
        }

        h1 {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
            margin-bottom: 20px;
        }

        p.lead {
            font-size: 1.4rem;
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.6);
            margin-bottom: 30px;
        }

        .btn-primary {
            padding: 12px 30px;
            font-size: 1.2rem;
            border-radius: 50px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px rgba(255, 255, 255, 0.8);
        }
    </style>
</head>

<body>
    <div>
        <h1>Bem-vindo ao quiz sobre a Disney 🏰✨</h1>
        <p class="lead">Teste seus conhecimentos com {{ $total_perguntas }} perguntas desafiadoras.</p>
        <a href="{{ route('responder') }}" class="btn btn-primary btn-lg">Iniciar Quiz</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
