<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = [
        'Rojo',
        'Azul', 
        'Verde', 
        'Amarillo', 
        'Negro', 
        'Blanco', 
        'Gris', 
        'Naranja', 
        'Rosa', 
        'Morado'];

        foreach ($colors as $color) {
            Color::create(['name' => $color]);
        }
    }
}
