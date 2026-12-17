<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\CompanyStatistic;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Sector;
use App\Models\Service;
use App\Models\TeamMember;
class HomeController extends Controller {
    public function index() {
        return view('frontend.home', [
            'services' => Service::where('published', true)->orderBy('sort_order')->take(8)->get(),
            'sectors' => Sector::where('published', true)->orderBy('sort_order')->take(6)->get(),
            'projects' => Project::where('published', true)->orderBy('sort_order')->take(6)->get(),
            'clients' => Client::where('published', true)->orderBy('sort_order')->take(12)->get(),
            'publications' => Publication::where('published', true)->orderBy('sort_order')->take(6)->get(),
            'team' => TeamMember::where('published', true)->where('featured', true)->orderBy('sort_order')->take(6)->get(),
            'stats' => CompanyStatistic::orderBy('sort_order')->get(),
        ]);
    }
}
