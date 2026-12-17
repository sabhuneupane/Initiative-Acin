<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\News;
class NewsController extends Controller {
    public function index() {
        return view('frontend.news', [
            'news' => News::where('published', true)->latest('published_at')->latest()->get(),
            'events' => Event::where('published', true)->latest('event_date')->get(),
        ]);
    }
}
