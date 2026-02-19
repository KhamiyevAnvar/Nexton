<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class ProductDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => fake()->numberBetween($int1 = 1, $int2 = 10),
            'color_id' => fake()->numberBetween($int1 = 1, $int2 = 15),
            'category_id' => fake()->numberBetween($int1 = 1, $int2 = 9),
            'size_id' => fake()->numberBetween($int1 = 1, $int2 = 4),
            'material_id' => fake()->numberBetween($int1 = 1, $int2 = 3),
            'tag_id' => fake()->numberBetween($int1 = 1, $int2 = 4),
            'quantity' => fake()->numberBetween($int1 = 1, $int2 = 20),
            'price' => fake()->numberBetween($int1 = 100, $int2 = 2700),
            'barcode_number' => fake()->numberBetween($int1 = 1000000, $int2 = 9999999),
            'status' => fake()->numberBetween($int1 = 1, $int2 = 3),
        ];
    }
}
