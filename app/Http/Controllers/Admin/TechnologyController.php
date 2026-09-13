<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        $technologies = Technology::withCount('projects')->latest()->paginate(15);
        return view('admin.technologies.index', compact('technologies'));
    }

    public function create(): View
    {
        return view('admin.technologies.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:technologies,name',
            'slug' => 'nullable|string|max:255|unique:technologies,slug',
            'category' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        Technology::create($validated);

        return redirect()->route('admin.technologies.index')->with('success', 'Teknologi berhasil ditambahkan!');
    }

    public function edit(Technology $technology): View
    {
        return view('admin.technologies.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:technologies,name,' . $technology->id,
            'slug' => 'required|string|max:255|unique:technologies,slug,' . $technology->id,
            'category' => 'required|string|max:100',
            'icon' => 'nullable|string|max:100',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $technology->update($validated);

        return redirect()->route('admin.technologies.index')->with('success', 'Teknologi berhasil diperbarui!');
    }

    public function destroy(Technology $technology): RedirectResponse
    {
        $technology->projects()->detach();
        $technology->delete();

        return redirect()->route('admin.technologies.index')->with('success', 'Teknologi berhasil dihapus!');
    }
}
