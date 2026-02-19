<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Card>
 */
class CardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => fake()->numberBetween($int1 = 1, $int2 = 10),
            'name' => fake()->text($max = 20),
            'card_number' => fake()->numberBetween($a = 1111000000000000, $b = 9999999999999999),
        ];
    }
}
