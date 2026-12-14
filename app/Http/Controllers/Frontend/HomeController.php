<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Sector;
use App\Models\Project;
use App\Models\Client;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Models\CompanyStatistic;
class HomeController extends Controller {
    public function index() {
        return view('frontend.home', [
            'services'=>Service::where('published',true)->take(6)->get(),
            'sectors'=>Sector::take(6)->get(),
            'projects'=>Project::where('published',true)->where('featured',true)->take(6)->get(),
            'clients'=>Client::take(12)->get(),
            'publications'=>Publication::where('published',true)->latest()->take(6)->get(),
            'team'=>TeamMember::where('featured',true)->take(6)->get(),
            'stats'=>CompanyStatistic::all(),
        ]);
    }
}