<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'Projects' => Project::count(),
                'Ongoing projects' => Project::where('status', 'ongoing')->count(),
                'Completed projects' => Project::where('status', 'completed')->count(),
                'Services' => Service::count(),
                'Team members' => TeamMember::count(),
                'Clients' => Client::count(),
                'Publications' => Publication::count(),
                'News posts' => News::count(),
                'New inquiries' => Inquiry::where('status', 'new')->count(),
            ],
            'recentInquiries' => Inquiry::latest()->take(5)->get(),
        ]);
    }
}
