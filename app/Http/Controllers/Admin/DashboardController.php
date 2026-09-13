<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Admin CMS Dashboard with summary statistics.
     */
    public function index(): View
    {
        $stats = [
            'total_projects' => Project::count(),
            'published_projects' => Project::published()->count(),
            'featured_projects' => Project::featured()->count(),
            'total_categories' => Category::count(),
            'total_technologies' => Technology::count(),
            'total_experiences' => Experience::count(),
            'total_educations' => Education::count(),
            'total_certificates' => Certificate::count(),
            'total_messages' => Message::count(),
            'unread_messages' => Message::whereNull('read_at')->count(),
        ];

        $recentProjects = Project::with('category')->orderBy('sort_order')->take(5)->get();
        $recentMessages = Message::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProjects', 'recentMessages'));
    }
}
