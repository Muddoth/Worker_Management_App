<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Department;

class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::inRandomOrder()->first()->id ?? Department::factory(),
            'name' => $this->faker->firstName(),
            'superpower' => $this->faker->randomElement(['Creativity', 'Leadership', 'Adaptability', 'Strategy', 'Empathy']),
            'image_path' => '/images/' . strtolower($this->faker->randomElement(['kaiji', 'yana', 'syam', 'nisa', 'zara', 'umida', 'tonegawa', 'luth', 'khosain'])) . '.png',
            'salary' => $this->faker->numberBetween(6000, 8000),
            'employment_status' => $this->faker->randomElement(['approved', 'pending', 'rejected', 'fired']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
