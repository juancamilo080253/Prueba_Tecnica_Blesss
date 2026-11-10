<?php

namespace Database\Seeders;

use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sizes = ['UNICA','S', 'M', 'L', 'XL', 'XXL', '28', '30', '32', '34', '36', '38', '40'];

        foreach ($sizes as $size) {
            Size::create(['name' => $size]);
        }
    }
}
