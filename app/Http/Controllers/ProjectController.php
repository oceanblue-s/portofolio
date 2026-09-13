<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of published projects with search & filtering.
     */
    public function index(Request $request): View
    {
        $categories = Category::withCount(['projects' => function ($query) {
            $query->published();
        }])->get();

        $query = Project::published()->with(['category', 'technologies'])->orderBy('sort_order');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->query('category'));
            });
        }

        if ($request->filled('q')) {
            $search = $request->query('q');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhereHas('technologies', function ($tq) use ($search) {
                      $tq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $projects = $query->paginate(9)->withQueryString();

        return view('pages.projects.index', compact('projects', 'categories'));
    }

    /**
     * Display the specified project case study.
     */
    public function show(string $slug): View
    {
        $project = Project::published()
            ->where('slug', $slug)
            ->with(['category', 'technologies'])
            ->firstOrFail();

        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->where('category_id', $project->category_id)
            ->take(3)
            ->get();

        if ($relatedProjects->isEmpty()) {
            $relatedProjects = Project::published()
                ->where('id', '!=', $project->id)
                ->orderBy('sort_order')
                ->take(3)
                ->get();
        }

        return view('pages.projects.show', compact('project', 'relatedProjects'));
    }
}
