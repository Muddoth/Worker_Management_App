<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Project;
use App\Models\Team;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('project_team', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Project::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignIdFor(Team::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_team');
    }
};
