<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class HomeController extends Controller
{
    public function index()
    {
        // Cargar algunos productos destacados para la vista principal
        $destacados = MenuItem::take(4)->get();

        return view('home', compact('destacados'));
    }
}
