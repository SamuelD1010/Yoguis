<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Yoguis</title>

    <style>
        body { margin: 0; font-family: Arial; background: #fafafa; }
        header { background: #ff4d4d; padding: 20px; text-align: center; color: #fff; }
        nav a { margin: 0 15px; color: #fff; text-decoration: none; font-weight: bold; }
        .container { max-width: 600px; margin: auto; padding: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px #0002; }
        label { font-weight: bold; display:block; margin-top: 15px; }
        input, textarea { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc; margin-top:5px; }
        button { margin-top: 20px; padding: 12px; width: 100%; background:#ff4d4d; color:#fff; border: none; border-radius:6px; font-size:16px; cursor:pointer; }
        button:hover { background:#e84343; }
        .success { background:#d4ffd4; padding:10px; margin-bottom:15px; border-left:4px solid #28a745; }
        footer { background: #222; color: #fff; text-align: center; padding: 15px; margin-top: 40px; }
    </style>
</head>
<body>

<header>
    <h1>Contacto</h1>
    <nav>
        <a href="/">Inicio</a>
        <a href="/menu">Menú</a>
        <a href="/contacto">Contacto</a>
    </nav>
</header>

<div class="container">
    <div class="card">

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form action="/contacto" method="POST">
            @csrf

            <label>Nombre</label>
            <input type="text" name="nombre" required>

            <label>Correo electrónico</label>
            <input type="email" name="email" required>

            <label>Mensaje</label>
            <textarea name="mensaje" rows="5" required></textarea>

            <button type="submit">Enviar mensaje</button>
        </form>
    </div>
</div>

<footer>
    © {{ date('Y') }} Yoguis Restaurante — Todos los derechos reservados
</footer>

</body>
</html>
