<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        $experiences = Experience::orderBy('sort_order')->paginate(15);
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create(): View
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|string|max:100',
            'end_date' => 'nullable|string|max:100',
            'is_current' => 'nullable|boolean',
            'description' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        $validated['is_current'] = $request->boolean('is_current');

        Experience::create($validated);

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman kerja berhasil ditambahkan!');
    }

    public function edit(Experience $experience): View
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'start_date' => 'required|string|max:100',
            'end_date' => 'nullable|string|max:100',
            'is_current' => 'nullable|boolean',
            'description' => 'required|string',
            'sort_order' => 'required|integer|min:0',
        ]);

        $validated['is_current'] = $request->boolean('is_current');

        $experience->update($validated);

        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman kerja berhasil diperbarui!');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();
        return redirect()->route('admin.experiences.index')->with('success', 'Pengalaman kerja berhasil dihapus!');
    }
}
