<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Service;
class ServicesController extends Controller {
    public function index() {
        return view('frontend.services', [
            'services' => Service::where('published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
