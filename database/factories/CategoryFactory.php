<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // $names = [
        //     'Casio',
        //     'Guess',
        //     'Lacoste',
        //     'Swatch',
        //     'Daniel Klein',
        //     'Ferrucci',
        //     'Fossil',
        //     'Seiko',
        //     'Adidas',
        // ];

        return [
            // 'name' => fake()->randomElement($names),
            // 'created_by' => fake()->numberBetween($int1 = 1, $int2 = 10),
        ];
    }
}
