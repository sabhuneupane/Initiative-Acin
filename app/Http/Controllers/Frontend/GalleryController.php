<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\GalleryImage;
class GalleryController extends Controller {
    public function index() {
        return view('frontend.gallery', [
            'images' => GalleryImage::with('category')->where('published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
