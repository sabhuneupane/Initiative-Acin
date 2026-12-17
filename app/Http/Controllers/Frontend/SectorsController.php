<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Sector;
class SectorsController extends Controller {
    public function index() {
        return view('frontend.sectors', [
            'sectors' => Sector::where('published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
