<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use  App\Models\Category;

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
            'name' => fake()->unique()->word(),
            'sku' => fake()->uuid(),
            'price' => fake()->numberBetween(1000, 1000000),
            'stock_quantity' => fake()->numberBetween(1, 1000),
            'category_id' => fake()->numberBetween(1, 3),
        ];
    }
}
