<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Team;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        $bios = [
            'Kaiji' => 'Kaiji is a risk-taker with sharp intuition under pressure.',
            'Yana' => 'Yana is a creative strategist with a gift for innovation.',
            'Nisa' => 'Nisa excels in analytical thinking and collaboration.',
            'Syam' => 'Syam is a calm planner who approaches challenges with precision.',
            'Khosain' => 'Khosain leads with discipline and strong decision-making skills.',
            'Luth' => 'Luth is an adaptable learner who thrives on experimentation.',
            'Umida' => 'Umida fosters teamwork and clear communication in every project.',
            'Zara' => 'Zara is a visionary thinker who blends creativity with strategy.',
            'Tonegawa' => 'Tonegawa upholds order and ensures consistent team performance.',
        ];

        $team = Team::inRandomOrder()->first() ?? Team::factory();

        $bio = $bios[$team->name] ?? $this->faker->sentence(8);
        $photo = $team->profilepicture ?? '/images/default.png';

        return [
            'team_id' => $team->id,
            'bio' => $bio,
            'photo' => $photo,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
