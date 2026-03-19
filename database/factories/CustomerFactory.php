<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        // create a person for the customer
        $person = \App\Models\Person::factory()->create();
        return [
            'person_id' => $person->id,
            'company_id' => null,
        ];
    }
}
