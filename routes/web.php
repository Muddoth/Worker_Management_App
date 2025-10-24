<?php
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ProjectController;

Route::view('/', 'home');

// Team CRUD routes
Route::get('/teams', [TeamController::class, 'index'])->name('teams.index');
Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');
Route::get('/teams/{id}/edit', [TeamController::class, 'edit'])->name('teams.edit');
Route::patch('/teams/{id}', [TeamController::class, 'update'])->name('teams.update');
Route::delete('/teams/{id}', [TeamController::class, 'destroy'])->name('teams.delete');
Route::get('/teams/{id}', [TeamController::class, 'show'])->name('teams.show');


//Project CRUD routes

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects/store', [ProjectController::class, 'store'])->name('projects.store');
Route::get('/projects/{id}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
Route::patch('/projects/{id}', [ProjectController::class, 'update'])->name('projects.update');
Route::delete('/projects/{id}', [ProjectController::class, 'delete'])->name('projects.delete');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');


// Other pages
Route::get('/calendar', function () {

    $projects = Project::select('name', 'deadline')->get();   
    return view('calendar', compact('projects'));
 })->name('calendar');

Route::get('/reports', function () { return view('reports'); });
