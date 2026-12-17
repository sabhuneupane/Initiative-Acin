<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Project;
class ProjectsController extends Controller {
    public function index() {
        return view('frontend.projects', [
            'projects' => Project::where('published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
