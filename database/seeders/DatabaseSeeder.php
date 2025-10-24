<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Team;
use App\Models\Profile;
use App\Models\Department;
use App\Models\Project;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create departments first
        Department::factory(3)->create();

        // Predefined unique team members (for both teams & profiles)
        $teams = [
            ['Kaiji', 'Risk-taking', '/images/kaiji.png', 7000, 'Kaiji is a risk-taker with sharp intuition under pressure.'],
            ['Yana', 'Creativity', '/images/yana.png', 7200, 'Yana is a creative strategist with a gift for innovation.'],
            ['Nisa', 'Analysis', '/images/nisa.png', 6800, 'Nisa excels in analytical thinking and collaboration.'],
            ['Syam', 'Precision', '/images/syam.png', 6900, 'Syam is a calm planner who approaches challenges with precision.'],
            ['Khosain', 'Leadership', '/images/khosain.png', 7500, 'Khosain leads with discipline and strong decision-making skills.'],
            ['Luth', 'Adaptability', '/images/luth.png', 6600, 'Luth is an adaptable learner who thrives on experimentation.'],
            ['Umida', 'Communication', '/images/umida.png', 6400, 'Umida fosters teamwork and clear communication in every project.'],
            ['Zara', 'Vision', '/images/zara.png', 7100, 'Zara is a visionary thinker who blends creativity with strategy.'],
            ['Tonegawa', 'Consistency', '/images/tonegawa.png', 7700, 'Tonegawa upholds order and ensures consistent team performance.'],
        ];

        // Insert predefined teams (unique ones) and create matching profiles
        foreach ($teams as $team) {
            $newTeam = Team::create([
                'department_id' => Department::inRandomOrder()->first()->id,
                'name' => $team[0],
                'superpower' => $team[1],
                'image_path' => $team[2],
                'salary' => $team[3],
            ]);

            // Create corresponding profile
            Profile::create([
                'team_id' => $newTeam->id,
                'bio' => $team[4],
                'photo' => $team[2], // reuse same image
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Then create 16 random additional teams
        $extraTeams = Team::factory(16)->create();

        // For each random team, create a matching profile
        foreach ($extraTeams as $team) {
            Profile::create([
                'team_id' => $team->id,
                'bio' => fake()->sentence(10),
                'photo' => '/images/' . strtolower($team->name) . '.png',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Project::factory(5)->create()->each(function ($project) {
            // randomly attach 2–4 teams per project
            $teamIds = Team::inRandomOrder()->take(rand(2, 4))->pluck('id');
            $project->teams()->attach($teamIds);
        });
    }
}
