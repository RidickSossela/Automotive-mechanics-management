<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceOrder>
 */
class ServiceOrderFactory extends Factory
{
    public function definition(): array
    {
    $customer = \App\Models\Customer::factory()->create();
    $vehicle = \App\Models\Vehicle::factory()->create(['owner_id' => $customer->id]);
        return [
            'code' => strtoupper(fake()->bothify('ORD-###')),
            'observation' => fake()->sentence(),
            'scheduledDate' => now()->toDateString(),
            'getReadyDate' => now()->toDateString(),
            'checkoutDate' => now()->toDateString(),
            'status' => 'open',
            'value' => 0,
            'discount' => 0,
            'customer_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'employee_id' => null,
        ];
    }
}
