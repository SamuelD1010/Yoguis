<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/PlaceSeeder.php
public function run()
{
    $place = \App\Models\Place::create([
        'name' => "Yogui's Comida Rápida",
        'slug' => 'yoguis-bucaramanga',
        'description' => 'Hamburguesas y comida rápida en Hacienda San Juan, Bucaramanga.',
        'address' => 'Calle 87, barrio Hacienda San Juan, Bucaramanga, Santander, Colombia',
        'phone' => '3174976517',
        'instagram' => 'https://www.instagram.com/yoguis.bga',
        'image' => 'places/yoguis-main.jpg'
    ]);

    $cat = \App\Models\MenuCategory::create([
        'name' => 'Hamburguesas',
        'place_id' => $place->id,
    ]);

    \App\Models\MenuItem::create([
        'menu_category_id' => $cat->id,
        'name' => 'Tridente (la más pedida)',
        'description' => 'Doble carne, pollo, queso y toppings especiales.',
        'price' => 22000,
        'image' => 'menu/tridente.jpg'
    ]);

    // agrega más items usando datos de carta.menu o Rappi. 
}

}
