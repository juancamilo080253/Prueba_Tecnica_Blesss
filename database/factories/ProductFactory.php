<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => fake()->unique()->bothify('SKU-######'), // Unique SKU code
            'name' => fake()->randomElement([
                'Camiseta Algodón Premium',
                'Pantalón Jean Clásico',
                'Zapatos de Cuero Formal',
                'Gorra Deportiva Ajustable',
                'Chaqueta Térmica Impermeable',
            ]),
            'image_path' => 'products/' . fake()->image('public/storage/products', 640, 480, 'fashion', false),
            'description' => fake()->sentence(),
            'base_price' => fake()->numberBetween(50000, 300000),
            'is_active' => fake()->boolean(80), // 80% de probabilidad de que el producto esté activo
            
        ];
    }
}
