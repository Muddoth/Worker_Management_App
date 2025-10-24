<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        $departments = ['Engineering', 'Design', 'Research', 'Operations', 'Management'];

        return [
            'name' => $this->faker->randomElement($departments),
            'floor' => $this->faker->numberBetween(1, 10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
