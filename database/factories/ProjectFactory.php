<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->catchPhrase(),              // Random project name
            'description' => $this->faker->paragraph(2),        // Short description
            'progress' => $this->faker->numberBetween(0, 100),  // Progress as percentage
            'deadline' => $this->faker->dateTimeBetween('now', '+3 months'), // Future deadline
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
