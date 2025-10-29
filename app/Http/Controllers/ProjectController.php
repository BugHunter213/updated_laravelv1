<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // ✅ Display all projects
    public function index()
    {
        $projects = Project::all(); // kunin lahat ng project
        return view('dashboard', compact('projects')); // ipasa sa view
    }

    // ✅ Store a new project
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'deadline' => 'nullable|date',
        ]);

        Project::create([
            'name' => $request->name,
            'category' => $request->category,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('projects.index')->with('success', 'Project added successfully!');
    }

    // ✅ Update an existing project
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
        ]);

        $project->update($request->only('name', 'category', 'deadline'));

        return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
    }

    // ✅ Delete a project
    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }
}
