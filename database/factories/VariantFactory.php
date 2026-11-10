<?php

namespace Database\Factories;


use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VariantFactory>
 */
class VariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => \App\Models\Product::all()->unique()->random()->id,
            'size_id' => \App\Models\Size::all()->unique()->random()->id,
            'color_id' => \App\Models\Color::all()->unique()->random()->id,
            'stock' => fake()->numberBetween(0, 50),// Genera un número aleatorio entre 0 y 100
        ];
    }
}
