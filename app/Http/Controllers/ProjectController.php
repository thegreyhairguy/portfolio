<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Storage; // Required for deleting old images

class ProjectController extends Controller
{
    // Shows the form for creating a new project
    public function create()
    {
        return view('projects.create');
    }

    // Saves the data for a new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'tech_stack' => 'nullable|string|max:255',
            'github_url' => 'nullable|url',
            'live_url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Validate the image
        ]);

        // Handle the file upload securely
        if ($request->hasFile('image')) {
            // This saves the file to storage/app/public/projects
            $path = $request->file('image')->store('projects', 'public');
            // Save the file path to the database array
            $validated['image_path'] = $path;
        }

        Project::create($validated);

        return redirect()->route('dashboard')->with('status', 'Project added successfully!');
    }

    // NEW: Updates an existing project directly from the dashboard tab
    public function updateInline(Request $request, $id)
    {
        // 1. Find the project
        $project = Project::findOrFail($id);
        
        // 2. Validate the incoming data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tech_stack' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // 3. Update the text fields
        $project->title = $validated['title'];
        $project->tech_stack = $validated['tech_stack'];

        // 4. Handle a new image upload
        if ($request->hasFile('image')) {
            
            // Delete the old image from the server if it exists
            if ($project->image_path && Storage::disk('public')->exists($project->image_path)) {
                Storage::disk('public')->delete($project->image_path);
            }

            // Save the new image
            $path = $request->file('image')->store('projects', 'public');
            $project->image_path = $path;
        }

        // 5. Save changes to MySQL
        $project->save();

        // 6. Redirect back silently
        return back()->with('status', 'Project updated successfully!');
    }
}