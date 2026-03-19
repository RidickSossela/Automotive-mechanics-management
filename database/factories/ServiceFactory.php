<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->bothify('SRV-###')),
            'description' => fake()->words(3, true),
            'status' => 'open',
            'value' => 10000,
            'service_order_id' => null,
            // 'service_template_id' => null,
        ];
    }
}
