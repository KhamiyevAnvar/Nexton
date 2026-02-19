<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        // $names = [
        //     'Polad',
        //     'plastik',
        //     'Keramika'
        // ];
        return [
            // 'name' => fake()->domainName(),
            // 'created_by' => fake()->numberBetween($int1 = 1, $int2 = 20),
        ];
    }
}
