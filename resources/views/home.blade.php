@extends('layouts.app')

@section('content')

<style>
    .hero {
        text-align: center;
        padding: 80px 20px;
    }

    .hero h1 {
        font-size: 60px;
        color: #FFD000;
        text-shadow: 2px 2px 10px #000;
    }

    .food-gallery {
        margin-top: 50px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
    }

    .food-card {
        background: #111;
        padding: 15px;
        border-radius: 10px;
        border: 2px solid #FFD000;
        transition: 0.3s;
    }

    .food-card:hover {
        transform: scale(1.05);
    }

    .food-card img {
        width: 100%;
        border-radius: 10px;
    }

    .food-card h3 {
        text-align: center;
        color: #FFD000;
        margin-top: 10px;
    }
</style>

<div class="hero">
    <h1>Bienvenido a Yoguis</h1>
    <p>La mejor comida rápida con el toque del oso 🐻🔥</p>
</div>

<h2 style="color:#FFD000;">Algunas de nuestras especialidades</h2>

<div class="food-gallery">

    <div class="food-card">
        <img src="/img/burger1.png" alt="Hamburguesa">
        <h3>Hamburguesa Especial</h3>
    </div>

    <div class="food-card">
        <img src="/img/wings.png" alt="Alitas">
        <h3>Alitas BBQ</h3>
    </div>

    <div class="food-card">
        <img src="/img/burrito.jpg" alt="Burrito">
        <h3>Burrito Yoguis</h3>
    </div>

    <div class="food-card">
        <img src="/img/fries.jpg" alt="Papas">
        <h3>Papas con queso</h3>
    </div>

</div>

@endsection
