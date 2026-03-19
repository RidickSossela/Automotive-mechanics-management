<?php
// database/factories/EmployeeFactory.php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

class EmployeeFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Employee::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = ['Mecânico Júnior', 'Mecânico Sênior', 'Eletricista', 'Vendedor', 'Gerente'];

        return [
            'person_id' => Person::factory(), 
            'role' => $this->faker->randomElement($roles),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function manager(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'role' => 'Gerente',
            ];
        });
    }
}