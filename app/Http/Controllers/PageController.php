<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the Home page.
     */
    public function home(): View
    {
        $featuredProjects = Project::published()
            ->featured()
            ->with(['category', 'technologies'])
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $allProjectsCount = Project::published()->count();
        $experiences = Experience::orderBy('sort_order')->take(2)->get();
        $education = Education::first();
        $technologies = Technology::all()->groupBy('category');

        return view('pages.home', compact(
            'featuredProjects',
            'allProjectsCount',
            'experiences',
            'education',
            'technologies'
        ));
    }

    /**
     * Display the About page.
     */
    public function about(): View
    {
        $experiences = Experience::orderBy('sort_order')->get();
        $educations = Education::all();
        $certificates = Certificate::all();

        return view('pages.about', compact('experiences', 'educations', 'certificates'));
    }

    /**
     * Display the Skills & Tech Stack page.
     */
    public function skills(): View
    {
        $technologies = Technology::withCount('projects')->get()->groupBy('category');

        return view('pages.skills', compact('technologies'));
    }

    /**
     * Display the Experience & Education page.
     */
    public function experience(): View
    {
        $experiences = Experience::orderBy('sort_order')->get();
        $educations = Education::all();
        $certificates = Certificate::all();

        return view('pages.experience', compact('experiences', 'educations', 'certificates'));
    }
}
