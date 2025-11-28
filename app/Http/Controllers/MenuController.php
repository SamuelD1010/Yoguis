<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class MenuController extends Controller
{
    public function index()
    {
        $menu = MenuItem::all();

        return view('menu.index', compact('menu'));
    }
}
