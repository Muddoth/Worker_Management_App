<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->simplePaginate(6);
        return view('projects.index', compact('projects'));
    }
    public function create()
    {
        $teams = Team::with(['department', 'projects'])->get();

        return view('projects.create', ['teams' => $teams]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'progress' => 'nullable|integer|min:0|max:100',
                'deadline' => 'date',
                'team_ids' => 'array', // <— add this
            ]
        );

        // Step 1: Create the project
        $project = Project::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'progress' => $validated['progress'] ?? 0,
            'deadline' => $validated['deadline'] ?? null,
        ]);

        // Step 2: Attach teams to the project (if any)
        if (!empty($validated['team_ids'])) {
            $project->teams()->sync($validated['team_ids']);
        }

        return redirect()->route('projects.index')->with('success', 'Project created successfully!');
    }

    public function edit($id)
    {
        //fetch old data
        $project = Project::findOrFail($id);
        $teamsinproject = $project->teams;
        // Get IDs of teams already in this project
        $teamIdsInProject = $teamsinproject->pluck('id');
        // Fetch only teams not yet in the project
        $teams = Team::whereNotIn('id', $teamIdsInProject)->get();


        return view('projects.edit', compact('project', 'teams', 'teamsinproject'));
    }
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'progress' => 'nullable|integer|min:0|max:100',
            'deadline' => 'date',
            'team_ids' => 'array', // array of selected teams
        ]);

        // Update project fields
        $project->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'progress' => $validated['progress'] ?? 0,
            'deadline' => $validated['deadline'] ?? null,
        ]);

        // Sync teams: add new, keep existing, remove unselected
        $project->teams()->sync($validated['team_ids'] ?? []);

        return redirect()->route('projects.show', $project->id)
            ->with('success', 'Project updated successfully!');
    }

    public function delete($id)
    {
        $project = Project::findOrFail($id); // Get the project
        $project->delete(); // Soft delete (or forceDelete if you want permanent deletion)

        return redirect()->route('projects.index') // <-- usually redirect to index, not to delete
            ->with('success', 'Project deleted successfully!');
    }



    public function show($id)
    {
        $project = Project::findOrFail($id);

        return view('projects.show', compact('project'));
    }
}
