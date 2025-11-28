<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - Yoguis</title>

    <style>
        body { margin: 0; font-family: Arial; background: #f3f3f3; }
        header { background: #ff4d4d; padding: 20px; text-align: center; color: #fff; }
        nav a { margin: 0 15px; color: #fff; text-decoration: none; font-weight: bold; }
        .container { max-width: 1000px; margin: auto; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
        .item { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px #0002; }
        .item h3 { margin: 0 0 10px; }
        footer { background: #222; color: #fff; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<header>
    <h1>Menú de Yoguis</h1>
    <nav>
        <a href="/">Inicio</a>
        <a href="/menu">Menú</a>
        <a href="/contacto">Contacto</a>
    </nav>
</header>

<div class="container">
    <h2>Platos Disponibles</h2>

    <div class="grid">
        @foreach ($menu as $plato)
            <div class="item">
                <h3>{{ $plato['nombre'] }}</h3>
                <p>{{ $plato['descripcion'] }}</p>
                <strong>${{ number_format($plato['precio'], 0, ',', '.') }}</strong>
            </div>
        @endforeach
    </div>
</div>

<footer>
    © {{ date('Y') }} Yoguis Restaurante — Todos los derechos reservados
</footer>

</body>
</html>
