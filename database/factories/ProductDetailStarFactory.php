<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductDetailStar>
 */
class ProductDetailStarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_detail_id' => fake()->numberBetween($int1 = 1, $int2 = 50),
            'user_id' => fake()->numberBetween($int1 = 1, $int2 = 10),
            'star' => fake()->numberBetween($int1 = 1, $int2 = 5),
            'comment' => fake()->text($max = 100),
        ];
    }
}