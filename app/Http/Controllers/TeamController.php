<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Department;
use App\Models\Scopes\TeamScope;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    // Display all teams
    public function index()
    {
        //1. No Scope
        $teams = Team::latest()->simplePaginate(8);

        //2. Global Annonymous
        #$teams = Team::withoutGlobalScope('employmentStatus')->latest()->simplePaginate(8);

        //3. Global Class Based
        #$teams = Team::withoutGlobalScope(TeamScope::class)->latest()->simplePaginate(8);

        //4. Local 
        #$teams = Team::withoutGlobalScope('employmentStatus')->withoutGlobalScope(TeamScope::class)->approved()->latest()->simplePaginate(8);

        return view('teams.index', compact('teams'));
    }

    // Show create form
    public function create()
    {
        $departments = Department::all();
        $projects = Project::all();
        return view('teams.create', compact('departments', 'projects'));
    }

    // Store new team
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'superpower' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $team = Team::create($request->only('name', 'superpower', 'salary', 'department_id'));

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = str_replace(' ', '_', $team->name) . '.' . $photo->getClientOriginalExtension();
            $path = 'images/' . $filename;
            $photo->move(public_path('images'), $filename);
            $team->update(['image_path' => $path]);
        }

        Profile::create([
            'team_id' => $team->id,
            'bio' => $request->bio,
        ]);

        return redirect()->route('teams.index')->with('success', 'Team member created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        $profile = Profile::where('team_id', $id)->first();
        $departments = Department::all();
        $projects = Project::all();

        return view('teams.edit', compact('team', 'departments', 'profile', 'projects'));
    }

    // Update team
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'superpower' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $team->update($request->only('name', 'superpower', 'salary', 'department_id'));
        $team->projects()->sync($request->input('project_ids', []));


        if ($request->hasFile('photo')) {
            if ($team->image_path && file_exists(public_path($team->image_path))) {
                unlink(public_path($team->image_path));
            }

            $photo = $request->file('photo');
            $filename = str_replace(' ', '_', $team->name) . '.' . $photo->getClientOriginalExtension();
            $path = 'images/' . $filename;
            $photo->move(public_path('images'), $filename);
            $team->update(['image_path' => $path]);
        }

        $profile = Profile::where('team_id', $id)->first();
        if ($profile) {
            $profile->update(['bio' => $request->bio]);
        }

        return redirect()->route('teams.index')->with('success', 'Team updated successfully!');
    }

    // Delete team
    public function destroy($id)
    {
        $team = Team::findOrFail($id);

        $profile = Profile::where('team_id', $id)->first();
        if ($profile) {
            $profile->delete();
        }

        if ($team->image_path && file_exists(public_path($team->image_path))) {
            unlink(public_path($team->image_path));
        }

        $team->delete();

        return redirect()->route('teams.index')->with('success', 'Team deleted successfully!');
    }

    // Show single team
    public function show($id)
    {
        $team = Team::with(['department', 'projects'])->findOrFail($id);
        $profiles = Profile::where('team_id', $id)->get();


        return view('teams.show', compact('team', 'profiles'));
    }
}
