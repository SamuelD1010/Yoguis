@extends('layouts.app')

@section('content')

<style>
    form {
        background: #111;
        padding: 30px;
        border-radius: 10px;
        border: 2px solid #FFD000;
    }

    label {
        display: block;
        font-weight: bold;
        margin-top: 15px;
        color: #FFD000;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        background: #222;
        border: 1px solid #FFD000;
        border-radius: 5px;
        color: #fff;
        margin-top: 5px;
    }

    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: #FFD000;
        color: #000;
        border: none;
        cursor: pointer;
        font-weight: bold;
        border-radius: 5px;
        font-size: 18px;
    }

    button:hover {
        opacity: 0.8;
    }
</style>

<h1 style="color:#FFD000;">Contáctanos</h1>

<form action="/contacto" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="name" required>

    <label>Correo:</label>
    <input type="email" name="email" required>

    <label>Mensaje:</label>
    <textarea name="message" rows="5" required></textarea>

    <button type="submit">Enviar mensaje</button>
</form>

@endsection
