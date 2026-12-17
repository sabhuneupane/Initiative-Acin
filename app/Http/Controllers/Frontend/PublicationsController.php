<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Publication;
class PublicationsController extends Controller {
    public function index() {
        return view('frontend.publications', [
            'publications' => Publication::with('category')->where('published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
