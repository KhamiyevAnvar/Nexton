<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 */
class TagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = ['New', 'Fashion', 'Trend', 'Discount'];

        return [
            'name' => fake()->randomElement($names),
            'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
        ];
    }
}
