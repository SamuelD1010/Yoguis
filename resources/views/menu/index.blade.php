@extends('layouts.app')

@section('content')

<style>
    .menu-grid {
        margin-top: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .menu-card {
        background: #111;
        padding: 10px;
        border-radius: 10px;
        border: 2px solid #FFD000;
        transition: 0.3s;
    }

    .menu-card:hover {
        transform: scale(1.05);
    }

    .menu-card img {
        width: 100%;
        border-radius: 10px;
        display: block;
    }
</style>

<h1 style="color:#FFD000; text-align:center;">Menú</h1>

<div class="menu-grid">

    @for ($i = 1; $i <= 7; $i++)
        <div class="menu-card">
            <img src="{{ asset('img/menu'.$i.'.png') }}" alt="Imagen menú {{ $i }}">
        </div>
    @endfor

</div>

@endsection
