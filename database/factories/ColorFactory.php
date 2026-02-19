<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Color>
 */
class ColorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $colors = [
            'White' => '#fff',
            'Black' => '#545468',
            'Gold' => '#d3bb51',
            'Gray' => '#dddddd',
            'Brown' => '#8b572a',
            'Red' => '#de001b',
            'Navy blue' => '#1f3897',
            'Blue' => '#71b2ff',
            'Metallic' => '#c27e57',
            'Pink' => '#ffa8e7',
            'Yellow' => '#ffe500',
            'Turquoise' => '#46c49e',
            'Orange' => '#f5a623',
            'Green' => '#7ed321',
            'Claret Red' => '#a52c36',
        ];



        return [
            // 'name' => fake()->colorName(),
            // 'hex_code' => fake()->hexColor(),
            // 'created_by' => fake()->numberBetween($int1 = 1, $int2 = 20),
        ];
    }
}
