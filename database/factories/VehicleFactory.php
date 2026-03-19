<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_id' => null,
            'plate' => strtoupper(fake()->bothify('ABC-####')),
            'brand' => fake()->company(),
            'model' => fake()->word(),
            'color' => fake()->safeColorName(),
            'year' => fake()->year(),
        ];
    }
}
