<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yoguis - Restaurante</title>

    <style>
        /* ============================
           ESTILOS GENERALES
        ============================ */
        body {
            margin: 0;
            background: #0a0a0a;
            color: #fff;
            font-family: Arial, Helvetica, sans-serif;
        }

        a { text-decoration: none; color: inherit; }

        header {
            background: #000;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #FFD000;
        }

        header img {
            height: 60px;
        }

        nav a {
            margin-left: 25px;
            font-size: 18px;
            color: #FFD000;
            font-weight: bold;
        }

        nav a:hover {
            opacity: 0.7;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        footer {
            margin-top: 60px;
            padding: 20px;
            background: #000;
            text-align: center;
            border-top: 3px solid #FFD000;
        }
    </style>
</head>
<body>

<header>
    <a href="/">
        <img src="/img/logo.png" alt="Logo Yoguis">
    </a>

    <nav>
        <a href="/">Inicio</a>
        <a href="/menu">Menú</a>
        <a href="/contacto">Contacto</a>
    </nav>
</header>

<div class="container">
    @yield('content')
</div>

<footer>
    <p>© {{ date('Y') }} Yoguis · Restaurante</p>
</footer>

</body>
</html>
