<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects in CMS.
     */
    public function index(): View
    {
        $projects = Project::with(['category', 'technologies'])
            ->orderBy('sort_order')
            ->paginate(15);

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        $categories = Category::all();
        $technologies = Technology::all();

        return view('admin.projects.create', compact('categories', 'technologies'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'category_id' => 'required|exists:categories,id',
            'role' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'short_description' => 'required|string|max:500',
            'description' => 'nullable|string',
            'responsibilities_text' => 'nullable|string',
            'key_features_text' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'featured' => 'nullable|boolean',
            'published' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $projectData = [
            'title' => $validated['title'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']),
            'category_id' => $validated['category_id'],
            'role' => $validated['role'],
            'website_url' => $validated['website_url'] ?? null,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'] ?? null,
            'featured' => $request->boolean('featured'),
            'published' => $request->boolean('published', true),
            'sort_order' => $validated['sort_order'],
        ];

        // Process responsibilities lines into array
        if (!empty($validated['responsibilities_text'])) {
            $lines = array_filter(array_map('trim', explode("\n", $validated['responsibilities_text'])));
            $projectData['responsibilities'] = array_values($lines);
        }

        // Process key features lines into array
        if (!empty($validated['key_features_text'])) {
            $lines = array_filter(array_map('trim', explode("\n", $validated['key_features_text'])));
            $projectData['key_features'] = array_values($lines);
        }

        // Upload hero image if provided
        if ($request->hasFile('hero_image')) {
            $projectData['hero_image'] = $request->file('hero_image')->store('projects', 'public');
        }

        $project = Project::create($projectData);

        if (!empty($validated['technologies'])) {
            $project->technologies()->sync($validated['technologies']);
        }

        return redirect()->route('admin.projects.index')->with('success', "Proyek '{$project->title}' berhasil ditambahkan!");
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        $categories = Category::all();
        $technologies = Technology::all();

        return view('admin.projects.edit', compact('project', 'categories', 'technologies'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects,slug,' . $project->id,
            'category_id' => 'required|exists:categories,id',
            'role' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'short_description' => 'required|string|max:500',
            'description' => 'nullable|string',
            'responsibilities_text' => 'nullable|string',
            'key_features_text' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'featured' => 'nullable|boolean',
            'published' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $projectData = [
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'category_id' => $validated['category_id'],
            'role' => $validated['role'],
            'website_url' => $validated['website_url'] ?? null,
            'short_description' => $validated['short_description'],
            'description' => $validated['description'] ?? null,
            'featured' => $request->boolean('featured'),
            'published' => $request->boolean('published'),
            'sort_order' => $validated['sort_order'],
        ];

        // Process responsibilities
        if (isset($validated['responsibilities_text'])) {
            $lines = array_filter(array_map('trim', explode("\n", $validated['responsibilities_text'])));
            $projectData['responsibilities'] = array_values($lines);
        }

        // Process key features
        if (isset($validated['key_features_text'])) {
            $lines = array_filter(array_map('trim', explode("\n", $validated['key_features_text'])));
            $projectData['key_features'] = array_values($lines);
        }

        // Handle image upload / replace
        if ($request->hasFile('hero_image')) {
            if ($project->hero_image && Storage::disk('public')->exists($project->hero_image)) {
                Storage::disk('public')->delete($project->hero_image);
            }
            $projectData['hero_image'] = $request->file('hero_image')->store('projects', 'public');
        }

        $project->update($projectData);

        $project->technologies()->sync($validated['technologies'] ?? []);

        return redirect()->route('admin.projects.index')->with('success', "Proyek '{$project->title}' berhasil diperbarui!");
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;
        if ($project->hero_image && Storage::disk('public')->exists($project->hero_image)) {
            Storage::disk('public')->delete($project->hero_image);
        }
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', "Proyek '{$title}' berhasil dihapus!");
    }
}
